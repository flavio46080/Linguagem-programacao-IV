<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;

class AlbumController extends Controller
{
    public function index()
    {
        $albuns = Album::all();

        return response()->json($albuns, 200);
    }
    public function show($id)
    {
        $album  = Album::with('albuns')->findOrFail($id);
        return response()->json($album, 200);
    }

    public function store(Request $request)
    {
        $novoAlbum  = Album::create($request->all());
        return response()->json($novoAlbum, 201);
    }

    public function update(Request $request, $id){
        $album = Album::FindOrFail($id);
        $album -> update($request->all());

        return response()->json($album,200);
    }

    public function destroy($id){
        $album = Album::FindORFail($id);
        $album->delete();
        return response()->json(['Mensagem' => 'Apaado com sucesso'], 200);
    }
}
