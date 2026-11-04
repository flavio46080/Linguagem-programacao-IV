<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MusicaController extends Controller
{
    public function index()
    {
        $musicas = [
            ['titulo' => 'One More Time', 'duracao' => '5:20'],
            ['titulo' => 'Get Lucky', 'duracao' => '6:07'],
        ];

        return response()->json($musicas);
    }
}
