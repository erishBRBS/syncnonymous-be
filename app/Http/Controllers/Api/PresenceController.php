<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresenceController extends Controller
{
    public function heartbeat(Request $request)
    {
        /** @var \App\Models\Guest $guest */
        $guest = $request->user();

        // Update presence
        $guest->update(['last_seen_at' => now()]);

        // Check if this guest is already in an ACTIVE room and not left yet
        $row = DB::table('room_participants')
            ->join('rooms', 'rooms.id', '=', 'room_participants.room_id')
            ->where('room_participants.guest_id', $guest->id)
            ->whereNull('room_participants.left_at')
            ->where('rooms.status', 'active')
            ->select('rooms.public_id')
            ->first();

        if ($row) {
            return response()->json([
                'status' => 'matched',
                'room_public_id' => $row->public_id,
            ]);
        }

        return response()->json([
            'status' => 'waiting',
        ]);
    }
}
