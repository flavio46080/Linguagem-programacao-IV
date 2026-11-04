<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('playlists')->group(function () {
    Route::get('/', [PlaylistController::class, 'index']);
    Route::post('/', [PlaylistController::class, 'store']);
    Route::delete('/{id}', [PlaylistController::class, 'destroy']);
    Route::post('/playlists/{id}/songs', [PlaylistController::class, 'addSong']);
});

Route::prefix('albuns')->group(function () {
    Route::get('/', [AlbumController::class, 'index']);
    Route::post('/', [AlbumController::class, 'store']);
    Route::get('/{id}', [AlbumController::class, 'show']);
    Route::put('/albuns/{id}', [AlbumController::class, 'update']);
    Route::delete('/albuns/{id}', [AlbumController::class, 'destroy']);
});

Route::prefix('artistas')->group(function () {
    Route::get('/', [ArtistaController::class, 'index']);
    Route::post('/', [ArtistaController::class, 'store']);
    Route::get('/{id}', [ArtistaController::class, 'show']);
    Route::put('/artistas/{id}', [ArtistaController::class, 'update']);
    Route::delete('/artistas/{id}', [ArtistaController::class, 'destroy']);
});

Route::post('/register', [AuthController::class, 'register']);