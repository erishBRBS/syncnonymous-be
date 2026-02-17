<?php

namespace App\Services;

use App\Events\MessageSent;
use App\Models\Guest;
use App\Models\Message;
use App\Models\Room;

class MessageService
{
public function send(Room $room, Guest $sender, string $content): Message
{
    if ($room->status !== 'active') {
        abort(409, 'Room is closed.');
    }

    $isParticipant = $room->participants()
        ->where('guest_id', $sender->id)
        ->whereNull('left_at')
        ->exists();

    if (!$isParticipant) {
        abort(403, 'Not a participant of this room.');
    }

    $message = Message::create([
        'room_id' => $room->id,
        'sender_guest_id' => $sender->id,
        'type' => 'text',
        'content' => $content,
    ]);

    // ✅ IMPORTANT: load sender so frontend can show name + determine isMe reliably
    $message->load('sender');

    // broadcast payload should include sender too
    broadcast(new MessageSent($room->public_id, $message))->toOthers();

    // return with sender
    return $message;
}

}
