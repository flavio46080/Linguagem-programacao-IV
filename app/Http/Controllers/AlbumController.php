<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlbumRequest;
use App\Http\Resources\AlbumResource;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $albuns = Album::with('artist')
            ->when($request->search, fn ($q, $busca) => $q->where('title', 'like', "%{$busca}%"))
            ->paginate(15);

        return AlbumResource::collection($albuns);
    }

    public function show($id)
    {
        return new AlbumResource(Album::with(['artist', 'songs'])->findOrFail($id));
    }

    public function store(AlbumRequest $request)
    {
        $dados = $request->validated();

        if ($request->hasFile('cover_image')) {
            $dados['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $album = Album::create($dados);

        return (new AlbumResource($album->load('artist')))->response()->setStatusCode(201);
    }

    public function update(AlbumRequest $request, $id)
    {
        $album = Album::findOrFail($id);
        $dados = $request->validated();

        if ($request->hasFile('cover_image')) {
            if ($album->cover_image && ! str_starts_with($album->cover_image, 'http')) {
                Storage::disk('public')->delete($album->cover_image);
            }
            $dados['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $album->update($dados);

        return new AlbumResource($album->load('artist'));
    }

    public function destroy($id)
    {
        Album::findOrFail($id)->delete();

        return response()->json(['mensagem' => 'Álbum apagado com sucesso.']);
    }
}