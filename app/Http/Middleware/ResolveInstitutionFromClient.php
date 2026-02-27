<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResolveInstitutionFromClient
{
    public function handle(Request $request, Closure $next)
    {
        // ✅ Only apply to API routes (extra safety)
        if(!$request->is('api/v1/projects*')) {
            return $next($request);
        }

        // ✅ Must be authenticated by Passport first
        $user = $request->user();
        if (!$user || !$user->token()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $token = $user->token();
        $clientId = $token->client_id ?? null;



        if (!$clientId) {
            return response()->json(['message' => 'Invalid token client'], 401);
        }

        // ✅ Find institution client record
        $client = DB::table('api_clients')
            ->where('client_id', $clientId)
            ->where('active', 1)
            ->first();

        if (!$client) {
            return response()->json(['message' => 'Client not authorized'], 403);
        }

        // ✅ IP allowlist check
        $allowedIps = [];

        // supports both JSON string and comma-separated string
        if (!empty($client->allowed_ips)) {
            // try JSON
            $decoded = json_decode($client->allowed_ips, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $allowedIps = $decoded;
            } else {
                // fallback comma separated: "10.0.0.1,10.0.0.2"
                $allowedIps = array_map('trim', explode(',', $client->allowed_ips));
            }
        }

        // If allowedIps is not empty -> enforce
        if (!empty($allowedIps)) {
            $ip = $request->ip();
            if (!in_array($ip, $allowedIps, true)) {
                return response()->json([
                    'message' => 'IP not allowed',
                    'ip' => $ip,
                ], 403);
            }
        }

        // ✅ Attach institution context
        $request->attributes->set('institution_code', $client->institution_code);

        return $next($request);
    }
}
