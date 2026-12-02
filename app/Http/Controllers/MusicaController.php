<?php

namespace App\Http\Controllers;

use App\Http\Requests\SongRequest;
use App\Http\Resources\SongResource;
use App\Models\Song;
use Illuminate\Http\Request;

class MusicaController extends Controller
{
    public function index(Request $request)
    {
        $musicas = Song::with('album.artist')
            ->when($request->search, fn ($q, $busca) => $q->where('title', 'like', "%{$busca}%"))
            ->paginate(15);

        return SongResource::collection($musicas);
    }

    public function show($id)
    {
        return new SongResource(Song::with('album.artist')->findOrFail($id));
    }

    public function store(SongRequest $request)
    {
        $dados = $request->safe()->except('audio');

        if ($request->hasFile('audio')) {
            $dados['audio_path'] = $request->file('audio')->store('songs', 'public');
        }

        $musica = Song::create($dados);

        return (new SongResource($musica->load('album.artist')))->response()->setStatusCode(201);
    }

    public function update(SongRequest $request, $id)
    {
        $musica = Song::findOrFail($id);
        $dados = $request->safe()->except('audio');

        if ($request->hasFile('audio')) {
            $dados['audio_path'] = $request->file('audio')->store('songs', 'public');
        }

        $musica->update($dados);

        return new SongResource($musica->load('album.artist'));
    }

    public function destroy($id)
    {
        Song::findOrFail($id)->delete();

        return response()->json(['mensagem' => 'Música apagada com sucesso.']);
    }
}