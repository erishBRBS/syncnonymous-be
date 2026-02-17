<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class Matched implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public int $guestId,
        public string $roomPublicId
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel("guest.{$this->guestId}")];
    }

    public function broadcastAs(): string
    {
        return 'matched';
    }

    public function broadcastWith(): array
    {
        return [
            'room_public_id' => $this->roomPublicId,
        ];
    }
}
