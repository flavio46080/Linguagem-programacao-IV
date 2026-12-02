<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MusicaController;
use App\Http\Controllers\PlaylistController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ---------- PÚBLICAS ----------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::apiResource('artistas', ArtistaController::class)->only(['index', 'show']);
Route::apiResource('albuns', AlbumController::class)->only(['index', 'show']);
Route::apiResource('musicas', MusicaController::class)->only(['index', 'show']);
Route::apiResource('playlists', PlaylistController::class)->only(['index', 'show']);

// ---------- PROTEGIDAS (precisam do Bearer Token) ----------

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => new UserResource($request->user()));
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('artistas', ArtistaController::class)->except(['index', 'show']);
    Route::apiResource('albuns', AlbumController::class)->except(['index', 'show']);
    Route::apiResource('musicas', MusicaController::class)->except(['index', 'show']);
    Route::apiResource('playlists', PlaylistController::class)->except(['index', 'show']);

    Route::post('/playlists/{id}/songs', [PlaylistController::class, 'addSong']);
    Route::delete('/playlists/{id}/songs/{songId}', [PlaylistController::class, 'removeSong']);
});