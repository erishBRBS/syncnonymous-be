<?php

namespace App\Console\Commands;

use App\Events\RoomClosed;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CloseStaleRooms extends Command
{
    protected $signature = 'chat:close-stale-rooms {--inactive=40}';
    protected $description = 'Close rooms if a guest is inactive (tab closed / disconnected)';

    public function handle(): int
    {
        $inactiveSeconds = (int) $this->option('inactive');
        $cutoff = now()->subSeconds($inactiveSeconds);

        $staleGuestIds = Guest::where('status', 'in_room')
            ->where(function ($q) use ($cutoff) {
                $q->whereNull('last_seen_at')->orWhere('last_seen_at', '<', $cutoff);
            })
            ->pluck('id');

        if ($staleGuestIds->isEmpty()) {
            return self::SUCCESS;
        }

        $rooms = Room::where('status', 'active')
            ->whereHas('participants', fn ($q) => $q->whereIn('guest_id', $staleGuestIds)->whereNull('left_at'))
            ->get();

        foreach ($rooms as $room) {
            DB::transaction(function () use ($room) {
                $room->refresh();
                if ($room->status !== 'active') return;

                $room->participants()->whereNull('left_at')->update(['left_at' => now()]);

                $room->update([
                    'status' => 'closed',
                    'closed_at' => now(),
                    'closed_reason' => 'timeout',
                ]);

                broadcast(new RoomClosed($room->public_id, 'timeout'));
            });
        }

        // mark stale guests offline (optional cleanup)
        Guest::whereIn('id', $staleGuestIds)->update(['status' => 'offline']);

        return self::SUCCESS;
    }
}
