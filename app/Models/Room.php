<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['public_id', 'status', 'closed_at', 'closed_reason'];

    protected $casts = [
        'closed_at' => 'datetime',
    ];

    public function participants()
    {
        return $this->hasMany(RoomParticipant::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
