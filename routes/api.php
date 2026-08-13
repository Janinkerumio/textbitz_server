<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlastController;
use Illuminate\Support\Facades\Broadcast;

Route::get('/health', fn () => response()->json(['alive' => true]));

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Broadcast::routes([
    'middleware' => ['auth:sanctum']
]);

Route::middleware('auth:sanctum')->group( function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/blasts', [BlastController::class, 'storeBlast']);
    Route::post('/blasts/{blast}/recipients', [BlastController::class, 'storeRecipients']);

    Route::get('/blast/{blast}/status', [BlastController::class, 'pushToClient']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

