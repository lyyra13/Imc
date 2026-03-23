<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/usuario/form', [UsuarioController::class, 'form']);
Route::post('/usuario/salvar', [UsuarioController::class, 'salvar']);
