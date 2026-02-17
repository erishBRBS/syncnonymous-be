<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaitingQueue extends Model
{
    protected $table = 'waiting_queues';
    public $timestamps = false;

    protected $fillable = ['guest_id', 'enqueued_at'];

    protected $casts = [
        'enqueued_at' => 'datetime',
    ];
}
