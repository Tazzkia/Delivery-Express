<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Str;


class CreateDefaultUserProfile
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
    public function handle(object $event): void
    {
        $user = $event->user;

        // Cek apakah profile belum dibuat
        if (!$user->profile) {
            $user->profile()->create([
                'username' => 'user_' . Str::random(8),
                'address' => '',
            ]);
        }
    }
}
