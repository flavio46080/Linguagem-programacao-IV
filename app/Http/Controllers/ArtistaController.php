<?php

namespace App\Http\Controllers;

use App\Models\Artist;

use Illuminate\Http\Request;

class ArtistaController extends Controller
{
    public function store(Request $request)
    {
        $novoArtista = Artist::create($request->all());
        return response()->json($novoArtista, 201);
    }

    public function index()
    {
        $artista = Artist::all();

        return response()->json($artista, 200);
    }

    public function show($id)
    {
        $artista = Artist::findOrfair($id);

        return response()->json($artista, 200);
    }

    public function update(Request $request, $id)
    {
        $artista = Artist::findOrfail($id);

        $artista->update($request->all());

        return response()->json($artista, 200);
    }

            public function destroy($id) {
        $artista = Artist::findOrFail($id);

        // Executa DELETE FROM artists WHERE id = ?
        $artista->delete();

        return response()->json(['mensagem' => 'Apagado com sucesso'], 200);
}

}