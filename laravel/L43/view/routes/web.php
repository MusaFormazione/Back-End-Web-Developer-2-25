<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');


Route::view('/pagina-2', 'cartella.pagina-annidata');


//sotto come creare endpoint get

Route::get('/pizze', function () {
    $pizze = [
       [
        'gusto' => 'Margherita',
        'prezzo' => 5,
        'disponibile' => true
       ],
       [
        'gusto' => 'Diavola',
        'prezzo' => 1,
        'disponibile' => true
       ],
       [
        'gusto' => 'Marinara',
        'prezzo' => 4,
        'disponibile' => true
       ]
    ];

    return $pizze;
});

Route::get('/pizze/{index}', function ($index) {
    $pizze = [
       [
        'gusto' => 'Margherita',
        'prezzo' => 5,
        'disponibile' => true
       ],
       [
        'gusto' => 'Diavola',
        'prezzo' => 1,
        'disponibile' => true
       ],
       [
        'gusto' => 'Marinara',
        'prezzo' => 4,
        'disponibile' => true
       ]
    ];

    return $pizze[$index];
});
