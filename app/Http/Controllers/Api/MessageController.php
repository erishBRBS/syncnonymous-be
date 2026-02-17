<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\MessageResource;
use App\Models\Room;
use App\Services\MessageService;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(SendMessageRequest $request, Room $room, MessageService $service)
    {
        $guest = $request->user();
        $message = $service->send($room, $guest, $request->input('content'));
        return new MessageResource($message);
    }

    public function index(Request $request, Room $room)
    {
        $guest = $request->user();

        $ok = $room->participants()->where('guest_id', $guest->id)->exists();
        if (!$ok) abort(403);

        $afterId = (int) $request->query('after_id', 0);

        $messages = $room->messages()
            ->with('room','sender') // ✅ add this
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->limit(200)
            ->get();


        return MessageResource::collection($messages);
    }
}
