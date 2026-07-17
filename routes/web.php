<?php

use App\Http\Controllers\ContatoController;
use App\Http\Controllers\GoogleReviewsController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\ServicosController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::get('/servicos', [ServicosController::class, 'index'])->name('servicos');
Route::get('/servicos/{slug}', [ServicosController::class, 'show'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('servicos.show');

Route::view('/sobre', 'sobre')->name('sobre');

Route::get('/contato', [ContatoController::class, 'index'])->name('contato');
Route::post('/contato', [ContatoController::class, 'store'])->name('contato.store');

Route::view('/politicas-de-atendimento', 'politicas')->name('politicas');

Route::get('/api/google-reviews', GoogleReviewsController::class)->name('api.google-reviews');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
