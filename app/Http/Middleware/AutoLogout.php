<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLogout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = session('lastActivityTime');
            $timeout = 5 * 60; // 5 dakika (sekunde 300)

            if ($lastActivity && (time() - $lastActivity) > $timeout) {
                Auth::logout();
                session()->flush(); // Ondoa data zote za session
                return redirect()->route('login')->with('message', 'Umeondolewa kwa sababu ya kutokuwa na shughuli.');
            }

            session(['lastActivityTime' => time()]);
        }

        return $next($request);
    }
}
