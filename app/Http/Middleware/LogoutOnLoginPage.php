<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutOnLoginPage
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            Auth::logout(); // Logout user
            $request->session()->invalidate(); // Invalidate session
            $request->session()->regenerateToken(); // Prevent CSRF attacks
        }

        return $next($request);
    }
}
