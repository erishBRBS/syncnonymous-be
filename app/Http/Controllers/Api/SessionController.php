<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StartSessionRequest;
use App\Http\Resources\GuestResource;
use App\Services\GuestService;

class SessionController extends Controller
{
    public function store(StartSessionRequest $request, GuestService $service)
    {
        [$guest, $token] = $service->startSession($request->input('display_name'));

        return response()->json([
            'guest' => new GuestResource($guest),
            'token' => $token,
        ]);
    }
}
