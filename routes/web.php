<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\MusicaController;

/*Desafio: 1 2 e 4*/

class Artista
{
    public string $nome;
    public string $estilo;
    public int $ouvintesMensais;

    public function __construct(string $nome, string $estilo, int $ouvintesMensais)
    {
        $this->nome = $nome;
        $this->estilo = $estilo;
        $this->ouvintesMensais = $ouvintesMensais;
    }
    public function isFamoso(): bool
    {
        return $this->ouvintesMensais > 1000000;
    }
}

Route::get('/', function () {
    return view('welcome');
});

/*Exercicio 3: colocando as informações; instanciando*/

route::get('/ex3', function () {
    $artista = new Artista('Bradockdan', 'Trap/Funk/Drill', 5000000);

    return response()->json($artista);
});

/*Exercicio 4: Lógica de Negócio (isFamoso)*/

route::get('/ex4', function () {
    $artista = new Artista('Bradockdan', 'Trap/Funk/Drill', 5000000);

    return response()->json([
        'Nome' => $artista->nome,
        'Estilo' => $artista->estilo,
        'Famoso' => $artista->isFamoso(),
    ]);
});

/*Exercicio 5: Arrays Associativos*/

route::get('/ex5', function () {
    $playlist = [
        'Nome' => 'treino Pesado',
        'Criador' => 'Flávio',
        'Musicas' => ['Musica 1', 'Musica 2', 'Musica 3'],
    ];

    return response()->json($playlist);
});

/*Exercicio 6: forçando erro*/

route::get('/ex6', function () {
    function somarNumeros(int $a, int $b)
    {
        return $a + $b;
    }

    return somarNumeros('abc', 5);
});

/* Neste exercicio eu entendo que o erro ocorre porque não é possivel somar string com int o laravel retona erro!*/

Route::get('/albuns', [AlbumController::class, 'index']);
Route::get('/albuns/{id}', [AlbumController::class, 'show']);
Route::get('/musicas', [MusicaController::class, 'index']);
