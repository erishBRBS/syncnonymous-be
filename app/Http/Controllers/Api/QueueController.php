<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Services\MatchmakingService;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function join(Request $request, MatchmakingService $service)
    {
        $guest = $request->user();
        $room = $service->joinQueueAndMatch($guest);

        if (!$room) {
            return response()->json(['status' => 'waiting']);
        }

        // load guests
        $room->load('participants.guest');

        $partner = $room->participants
            ->firstWhere('guest_id', '!=', $guest->id)
            ?->guest
            ?->display_name;

        return response()->json([
            'status' => 'matched',
            'room' => new RoomResource($room),
            'partner_name' => $partner ?? 'Anonymous',
        ]);
    }
}
