<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    public function creating(User $user): void
    {
        Log::info('User is about to be created');
    }

    public function created(User $user): void
    {
        Log::info('New user created: ' . $user->email);
    }

    public function updating(User $user): void
    {
        Log::info('User is about to be updated');
    }

    public function updated(User $user): void
    {
        Log::info('User updated: ' . $user->email);
    }

    public function deleting(User $user): void
    {
        Log::info('User is about to be deleted');
    }

    public function deleted(User $user): void
    {
        Log::info('User deleted: ' . $user->email);
    }
}
