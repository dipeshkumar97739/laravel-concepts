<?php

namespace App\Listeners;

use App\Events\UserLoggedInLogsRegister;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class RegisterLog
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
     */
    public function handle(UserLoggedInLogsRegister $event): void
    {
        $user = $event->user;

        Log::info('User logged in By email is: ' . $user->email);
    }
}
