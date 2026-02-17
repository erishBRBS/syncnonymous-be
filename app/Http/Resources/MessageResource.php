<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_public_id' => $this->room?->public_id,
            'sender_guest_id' => $this->sender_guest_id,
            'type' => $this->type,
            'content' => $this->content,
            'created_at' => $this->created_at?->toISOString(),
            'sender' => [
                'id' => $this->sender?->id,
                'display_name' => $this->sender?->display_name,
            ],
        ];
    }
}
