<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Session;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class StoreUserActiveSession
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     * 
     * When a user logs in, store their session ID as the active session.
     * This ensures only one device/browser can be logged in at a time.
     * 
     * The previous session is automatically invalidated because:
     * 1. We store the new session ID
     * 2. SingleDeviceSession middleware will detect mismatch on next request
     * 3. Old session will be logged out
     */
    public function handle(object $event): void
    {
        $user = $event->user;
        $sessionId = session()->getId();

        // Update user's active session to the new session ID
        // This automatically invalidates the old session
        $user->update([
            'user_active_session' => $sessionId,
        ]);
    }
}
