<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index(){
            $playlists = [
                ['nome' => 'Rock'],
                ['nome' => 'samba']
            ];
        return response()->json($playlists);             
    }

    public function store(Request $request){
    $nome = $request->input('nome_plalist');

    return response()->json([
        'mensagem' => 'Playlist criada com sucesso!',
        'Nome' => $nome
    ], 201);
    }

    public function destroy($id){
    return response()->json([
        'mensagem' => "Playlist $id removida com sucesso!"
    ]);
    }

    public function addSong(Request $request, $id){
    $playlist = Playlist::findOrfail($id);
    $playlist->songs()->attach($request->song_id);
    return response()->json($playlist->load('songs'));
    }
}

