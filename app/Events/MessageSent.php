<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use SerializesModels;

    public function __construct(
        public string $roomPublicId,
        public Message $message
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel("room.{$this->roomPublicId}");
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

public function broadcastWith(): array
{
    $this->message->loadMissing('sender');

    return [
        'id' => $this->message->id,
        'room_public_id' => $this->roomPublicId,
        'sender_guest_id' => $this->message->sender_guest_id,
        'type' => $this->message->type,
        'content' => $this->message->content,
        'created_at' => $this->message->created_at?->toISOString(),
        'sender' => [
            'id' => $this->message->sender?->id,
            'display_name' => $this->message->sender?->display_name,
        ],
    ];
}

}
