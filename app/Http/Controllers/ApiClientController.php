<?php

namespace App\Http\Controllers;

use App\Models\ApiClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\Client;
use Illuminate\Support\Str;
use Mpdf\Mpdf;

class ApiClientController extends Controller
{
    public function create()
    {
        // Show only OAuth clients that are NOT yet registered
        $oauthClients = DB::table('oauth_clients')
            ->where('revoked', 0)
            ->whereNotIn('id', function ($q) {
                $q->select('client_id')->from('api_clients');
            })
            ->get();

        return view('api-clients.create', compact('oauthClients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'         => 'required|exists:oauth_clients,id|unique:api_clients,client_id',
            'institution_code'  => 'required|string|max:20|unique:api_clients,institution_code',
            'institution_name'  => 'required|string|max:255',
            'allowed_ips'       => 'nullable|string',
            'active'            => 'required|boolean',
        ]);

        ApiClient::create([
            'client_id'        => $validated['client_id'],
            'institution_code' => strtoupper($validated['institution_code']),
            'institution_name' => $validated['institution_name'],
            'allowed_ips'      => $validated['allowed_ips']
                                    ? array_map('trim', explode(',', $validated['allowed_ips']))
                                    : null,
            'active'           => $validated['active'],
        ]);

        return redirect()->back()->with('success', 'Institution API Client registered successfully.');
    }

    // ApiClientController.php
    public function indexss()
    {
        $clients = ApiClient::with('oauthClient')->get();
        return view('api-clients.index', compact('clients'));
    }

    public function index()
    {
        $clients = ApiClient::orderBy('institution_name')->get();
        return view('api-clients.index', compact('clients'));
    }


    public function edit(ApiClient $apiClient)
    {
        return view('api-clients.edit', compact('apiClient'));
    }

    public function update(Request $request, ApiClient $apiClient)
    {
        $data = $request->validate([
            'institution_name' => 'required|string|max:255',
            'allowed_ips' => 'nullable|string',
            'scopes' => 'nullable|array',
            'active' => 'required|boolean',
        ]);

        $apiClient->update([
            'institution_name' => $data['institution_name'],
            'allowed_ips' => $data['allowed_ips']
                ? array_map('trim', explode(',', $data['allowed_ips']))
                : null,
            'scopes' => $data['scopes'] ?? [],
            'active' => $data['active'],
        ]);

        return redirect()
            ->route('api-clients.index')
            ->with('success', 'Institution API Client updated successfully');
    }

    public function revoke(ApiClient $apiClient)
    {
        Client::where('id', $apiClient->client_id)->update(['revoked' => 1]);
        $apiClient->update(['active' => 0]);

        return back()->with('success', 'Client revoked');
    }

    public function rotateSecret(ApiClient $apiClient)
    {
        $newSecret = Str::random(40);

        Client::where('id', $apiClient->client_id)
            ->update(['secret' => bcrypt($newSecret)]);

        return back()->with('secret', $newSecret);
    }

    public function credentialsPdf(ApiClient $apiClient)
{
    $oauthClient = \DB::table('oauth_clients')
        ->where('id', $apiClient->client_id)
        ->first();

    if (!$oauthClient) {
        abort(404, 'OAuth client not found');
    }

    $html = view('api-clients.credentials-pdf', [
        'institution' => $apiClient,
        'oauthClient' => $oauthClient,
    ])->render();

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_top' => 20,
        'margin_bottom' => 20,
        'tempDir' => storage_path('app/mpdf'),
    ]);

    $mpdf->WriteHTML($html);

    return response(
        $mpdf->Output(
            'ZiPS_API_Credentials_'.$apiClient->institution_code.'.pdf',
            'S'
        ),
        200,
        [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' =>
                'attachment; filename="ZiPS_API_Credentials_'.$apiClient->institution_code.'.pdf"',
        ]
    );
}

}
