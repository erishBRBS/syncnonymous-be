<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Services\RoomService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
public function leave(Request $request, Room $room, RoomService $service)
{
    $guest = $request->user();
    $closed = $service->leave($room, $guest, 'left');
    return new RoomResource($closed);
}
}
