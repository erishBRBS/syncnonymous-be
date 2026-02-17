<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class RoomClosed implements ShouldBroadcastNow
{
    public function __construct(
        public string $roomPublicId,
        public string $reason
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel("room.{$this->roomPublicId}");
    }

    public function broadcastAs(): string
    {
        return 'room.closed';
    }

    public function broadcastWith(): array
    {
        return ['reason' => $this->reason];
    }
}
