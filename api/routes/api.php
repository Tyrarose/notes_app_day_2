<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NoteController;

// Route::apiResource('notes', NoteController::class);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'team.context'])->group(function () {
    Route::apiResource('notes', NoteController::class);
    Route::post('/logout', [AuthController::class, 'logout']);

});

Route::middleware(['auth:sanctum', 'team.context'])->get('/user', function (Request $request) {
    $user = $request->user();

    return [
        'id' => $user->hash,
        'name' => $user->name,
        'email' => $user->email,
        'role' => $user->getRoleNames()->first() ?? 'No Role',
        'teams' => $user->teams->map(fn ($team) => [
            'id' => $team->id,
            'name' => $team->name,
        ]),
    ];
});
