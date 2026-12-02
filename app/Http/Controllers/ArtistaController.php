<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArtistRequest;
use App\Http\Resources\ArtistResource;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistaController extends Controller
{
    public function index(Request $request)
    {
        $artistas = Artist::query()
            ->when($request->search, fn ($q, $busca) => $q->where('name', 'like', "%{$busca}%"))
            ->paginate(15);

        return ArtistResource::collection($artistas);
    }

    public function show($id)
    {
        return new ArtistResource(Artist::with('albums')->findOrFail($id));
    }

    public function store(ArtistRequest $request)
    {
        $artista = Artist::create($request->validated());

        return (new ArtistResource($artista))->response()->setStatusCode(201);
    }

    public function update(ArtistRequest $request, $id)
    {
        $artista = Artist::findOrFail($id);
        $artista->update($request->validated());

        return new ArtistResource($artista);
    }

    public function destroy($id)
    {
        Artist::findOrFail($id)->delete();

        return response()->json(['mensagem' => 'Artista apagado com sucesso.']);
    }
}