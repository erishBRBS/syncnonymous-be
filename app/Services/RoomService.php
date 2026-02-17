<?php

namespace App\Services;

use App\Events\RoomClosed;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Support\Facades\DB;

class RoomService
{
    public function leave(Room $room, Guest $guest, string $reason = 'left'): Room
    {
        return DB::transaction(function () use ($room, $guest, $reason) {
            $room->refresh();

            $room->participants()
                ->where('guest_id', $guest->id)
                ->whereNull('left_at')
                ->update(['left_at' => now()]);

            if ($room->status === 'active') {
                $room->update([
                    'status' => 'closed',
                    'closed_at' => now(),
                    'closed_reason' => $reason,
                ]);

                broadcast(new RoomClosed($room->public_id, $reason));
            }

            $guest->update(['status' => 'offline']);

            return $room->load('participants');
        });
    }
}
