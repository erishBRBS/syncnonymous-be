<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'public_id' => $this->public_id,
            'status' => $this->status,
            'participants' => $this->participants->map(fn ($p) => [
                'guest_id' => $p->guest_id,
                'left_at' => $p->left_at?->toISOString(),
            ]),
            'closed_at' => $this->closed_at?->toISOString(),
            'closed_reason' => $this->closed_reason,
        ];
    }
}
