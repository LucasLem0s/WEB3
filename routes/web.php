<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('Home');
});

Route::get('/pagina2', function () {
    return view('Pagina2');
});