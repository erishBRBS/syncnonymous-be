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
        $guest = $request->user(); // Guest via auth:sanctum
        $room = $service->joinQueueAndMatch($guest);

        if (!$room) {
            return response()->json(['status' => 'waiting']);
        }

        return response()->json([
            'status' => 'matched',
            'room' => new RoomResource($room),
        ]);
    }
}
