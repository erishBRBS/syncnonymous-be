<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresenceController extends Controller
{
public function heartbeat(Request $request)
{
    $guest = $request->user();
    $guest->update(['last_seen_at' => now()]);

    $roomRow = DB::table('room_participants')
        ->join('rooms', 'rooms.id', '=', 'room_participants.room_id')
        ->where('room_participants.guest_id', $guest->id)
        ->whereNull('room_participants.left_at')
        ->where('rooms.status', 'active')
        ->select('rooms.id as room_id', 'rooms.public_id as room_public_id')
        ->first();

    if ($roomRow) {
        $partnerRow = DB::table('room_participants as rp')
            ->join('guests as g', 'g.id', '=', 'rp.guest_id')
            ->where('rp.room_id', $roomRow->room_id)
            ->whereNull('rp.left_at')
            ->where('rp.guest_id', '!=', $guest->id)
            ->select('g.display_name')
            ->first();

        return response()->json([
            'status' => 'matched',
            'room_public_id' => $roomRow->room_public_id,
            'partner_name' => $partnerRow->display_name ?? 'Anonymous',
        ]);
    }

    return response()->json(['status' => 'waiting']);
}

}
