<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomParticipant extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['room_id', 'guest_id', 'joined_at', 'left_at'];

    protected $casts = [
        'joined_at' => 'datetime',
        'left_at' => 'datetime',
    ];

    public function guest()
{
    return $this->belongsTo(\App\Models\Guest::class, 'guest_id');
}

}
