<?php

use App\Http\Controllers\ServicosController;
use App\Http\Controllers\ContatoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::get('/servicos', [ServicosController::class, 'index'])->name('servicos');

Route::view('/sobre', 'sobre')->name('sobre');

Route::get('/contato', [ContatoController::class, 'index'])->name('contato');
Route::post('/contato', [ContatoController::class, 'store'])->name('contato.store');
