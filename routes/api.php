<?php

use App\Http\Controllers\Api\SessionController;
use App\Http\Controllers\Api\QueueController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\PresenceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;

// Session start (anonymous)
Route::post('/session', [SessionController::class, 'store']);

// IMPORTANT: Broadcasting auth route, protected by Bearer token (no CSRF)
Broadcast::routes(['middleware' => ['auth:sanctum']]);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/queue/join', [QueueController::class, 'join']);
    Route::post('/heartbeat', [PresenceController::class, 'heartbeat']);

    Route::get('/rooms/{room:public_id}/messages', [MessageController::class, 'index']);
    Route::post('/rooms/{room:public_id}/messages', [MessageController::class, 'store']);

    Route::post('/rooms/{room:public_id}/leave', [RoomController::class, 'leave']);
});

