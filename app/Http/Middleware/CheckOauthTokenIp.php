<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckOauthTokenIp
{
    public function handle(Request $request, Closure $next)
    {
        // Only protect the token endpoint
        if (!$request->is('oauth/token')) {
            return $next($request);
        }

        // Passport expects form-urlencoded; client_id may come via body OR Basic Auth
        $clientId = $request->input('client_id');

        // If not in body, try Basic auth header: Authorization: Basic base64(client_id:client_secret)
        if (!$clientId) {
            $basic = $request->header('Authorization');
            if ($basic && str_starts_with($basic, 'Basic ')) {
                $decoded = base64_decode(substr($basic, 6)) ?: '';
                // format: "id:secret"
                if (str_contains($decoded, ':')) {
                    [$id, $secret] = explode(':', $decoded, 2);
                    $clientId = $id ?: null;
                }
            }
        }

        // If still missing, return a clear validation error
        if (!$clientId) {
            return response()->json([
                'message' => 'client_id is required'
            ], 422);
        }

        // Lookup your api client record
        $client = DB::table('api_clients')
            ->where('client_id', $clientId)
            ->where('active', 1)
            ->first();

        if (!$client) {
            return response()->json(['message' => 'Client not authorized'], 403);
        }

        // Allowlist check (JSON array or comma separated)
        $allowedIps = [];
        if (!empty($client->allowed_ips)) {
            $decoded = json_decode($client->allowed_ips, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $allowedIps = $decoded;
            } else {
                $allowedIps = array_map('trim', explode(',', $client->allowed_ips));
            }
        }

        if (!empty($allowedIps)) {
            $ip = $request->ip();
            if (!in_array($ip, $allowedIps, true)) {
                return response()->json([
                    'message' => 'IP not allowed',
                    'ip' => $ip,
                ], 403);
            }
        }

        return $next($request);
    }
}
