<?php

namespace App\Services;

use App\Models\Guest;

class GuestService
{
    public function startSession(string $displayName): array
    {
        $guest = Guest::create([
            'display_name' => trim($displayName),
            'status' => 'offline',
            'last_seen_at' => now(),
        ]);

        $token = $guest->createToken('guest-session')->plainTextToken;

        return [$guest, $token];
    }
}
