<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/acerca', function () {
    return view('prueba.acerca');
});

Route::get('/cursos', function () {
    $lista = [
        ['nombre' => 'mate', 'piso' => 'p1'],
        ['nombre' => 'fisica', 'piso' => 'p2'],
        ['nombre' => 'quimica', 'piso' => 'p3'],
        ['nombre' => 'algebra', 'piso' => 'p4'],
        ['nombre' => 'diseno web', 'piso' => 'p5'],
    ];
    return view('prueba.cursos',['lista' => $lista]);
});

