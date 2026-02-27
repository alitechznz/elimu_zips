<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SingleDeviceSession
{
    /**
     * Handle an incoming request.
     *
     * This middleware ensures that each user can only have one active session.
     * If the current session ID doesn't match the stored active session ID,
     * the user is logged out and redirected to login.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $currentSessionId = session()->getId();
            $activeSessionId = $user->user_active_session;

            // If user has no active session stored yet, this is first login or session was cleared
            // Do NOT logout - the Login event handler will store it
            if (!$activeSessionId) {
                // Session will be stored by StoreUserActiveSession listener on next request
                return $next($request);
            }

            // Check if current session matches the stored active session
            // Only logout if there's a mismatch AND the stored session is different
            if ($activeSessionId && $activeSessionId !== $currentSessionId) {
                // Session mismatch: user is logged in from another device
                Auth::logout();
                session()->invalidate();
                session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Your account is already logged in on another device or browser. Please log in again.',
                    ]);
            }
        }

        return $next($request);
    }
}
