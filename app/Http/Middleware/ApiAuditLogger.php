<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiAuditLogger
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            DB::table('api_access_logs')->insert([
                'institution_code' => $request->attributes->get('institution_code'),
                'client_id' => optional($request->user()?->token())->client_id,
                'endpoint' => $request->path(),
                'method' => $request->method(),
                'ip_address' => $request->ip(),
                'status_code' => $response->getStatusCode(),
                'user_agent' => substr($request->userAgent(), 0, 255),
                'payload_hash' => $request->isMethod('GET')
                    ? null
                    : hash('sha256', json_encode($request->except(['password','secret']))),
                'accessed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // ❗ Never block API because of logging failure
        }

        return $response;
    }
}
