<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RefreshSession
{
    /**
     * Handle the request and refresh the session.
     * This middleware extends the session lifetime by touching the session.
     * This is called on every request, allowing us to track user activity.
     * 
     * The session will remain active as long as the user makes requests.
     * Frontend inactivity detection will show the timeout modal after 1 minute
     * of no activity (no clicks, keyboard, scroll, or touch).
     */
    public function handle(Request $request, Closure $next)
    {
        // Touch session to extend its lifetime on every request
        // This ensures the session stays alive as long as the user is active
        if ($request->hasSession()) {
            // Record the last activity timestamp
            $request->session()->put('last_activity', now());
            // Touch the session to extend its lifetime
            $request->session()->touch();
        }

        // Let the route handler process and return the response
        return $next($request);
    }
}


