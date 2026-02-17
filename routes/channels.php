<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('room.{roomPublicId}', fn ($guest, $roomPublicId) => true);

// ✅ add this
Broadcast::channel('guest.{guestId}', function ($guest, $guestId) {
    return (int) $guestId === (int) $guest->id;
});
