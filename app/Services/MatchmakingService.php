<?php

namespace App\Services;

use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomParticipant;
use App\Models\WaitingQueue;
use App\Events\Matched;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MatchmakingService
{
    public function joinQueueAndMatch(Guest $me): ?Room
    {
        return DB::transaction(function () use ($me) {
            $me->update(['status' => 'waiting', 'last_seen_at' => now()]);

            WaitingQueue::firstOrCreate(
                ['guest_id' => $me->id],
                ['enqueued_at' => now()]
            );

            // lock queue so only one matcher can take the same person
            $otherQueue = WaitingQueue::query()
                ->where('guest_id', '!=', $me->id)
                ->orderBy('enqueued_at')
                ->lockForUpdate()
                ->first();

            if (!$otherQueue) {
                return null;
            }

            $other = Guest::query()->lockForUpdate()->findOrFail($otherQueue->guest_id);

            if ($other->status !== 'waiting') {
                $otherQueue->delete();
                return null;
            }

            $room = Room::create([
                'public_id' => (string) Str::uuid(),
                'status' => 'active',
            ]);

            RoomParticipant::create(['room_id' => $room->id, 'guest_id' => $me->id]);
            RoomParticipant::create(['room_id' => $room->id, 'guest_id' => $other->id]);

            $now = now();

            $me->update(['status' => 'in_room', 'last_seen_at' => $now]);
            $other->update(['status' => 'in_room', 'last_seen_at' => $now]);


            WaitingQueue::whereIn('guest_id', [$me->id, $other->id])->delete();

            return $room->load('participants');

             $room = Room::create([
                'public_id' => (string) Str::uuid(),
                'status' => 'active',
            ]);

            RoomParticipant::create(['room_id' => $room->id, 'guest_id' => $me->id]);
            RoomParticipant::create(['room_id' => $room->id, 'guest_id' => $other->id]);

            $now = now();
            $me->update(['status' => 'in_room', 'last_seen_at' => $now]);
            $other->update(['status' => 'in_room', 'last_seen_at' => $now]);

            WaitingQueue::whereIn('guest_id', [$me->id, $other->id])->delete();

            // ✅ IMPORTANT: broadcast AFTER commit so sure nasa DB na yung room
            DB::afterCommit(function () use ($room, $me, $other) {
                broadcast(new Matched($me->id, $room->public_id));
                broadcast(new Matched($other->id, $room->public_id));
            });

            return $room->load('participants');
        });
       
    }
}
