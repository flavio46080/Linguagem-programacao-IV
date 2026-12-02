<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddSongRequest;
use App\Http\Requests\PlaylistRequest;
use App\Http\Resources\PlaylistResource;
use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index(Request $request)
    {
        $playlists = Playlist::withCount('songs')
            ->when($request->search, fn ($q, $busca) => $q->where('name', 'like', "%{$busca}%"))
            ->paginate(15);

        return PlaylistResource::collection($playlists);
    }

    public function show($id)
    {
        return new PlaylistResource(Playlist::with('songs.album.artist')->findOrFail($id));
    }

    public function store(PlaylistRequest $request)
    {
        $playlist = Playlist::create($request->validated());

        return (new PlaylistResource($playlist))->response()->setStatusCode(201);
    }

    public function update(PlaylistRequest $request, $id)
    {
        $playlist = Playlist::findOrFail($id);
        $playlist->update($request->validated());

        return new PlaylistResource($playlist);
    }

    public function destroy($id)
    {
        Playlist::findOrFail($id)->delete(); // SoftDelete: vai para a "lixeira"

        return response()->json(['mensagem' => 'Playlist removida com sucesso.']);
    }

    public function addSong(AddSongRequest $request, $id)
    {
        $playlist = Playlist::findOrFail($id);
        $playlist->songs()->syncWithoutDetaching([$request->song_id]);

        return new PlaylistResource($playlist->load('songs.album.artist'));
    }

    public function removeSong($id, $songId)
    {
        $playlist = Playlist::findOrFail($id);
        $playlist->songs()->detach($songId);

        return response()->json(['mensagem' => 'Música removida da playlist.']);
    }
}