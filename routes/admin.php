<?php

use App\Http\Controllers\Painel\EntradaController;
use App\Http\Controllers\Painel\GeralController;
use App\Http\Middleware\SoAdministrador;
use Illuminate\Support\Facades\Route;

// As três únicas rotas abertas do painel. O teste AcessoTest falha se aparecer outra.
Route::controller(EntradaController::class)->prefix('entrar')->group(function () {
    Route::get('/', 'mostrar')->name('entrar');
    Route::middleware('throttle:entrar')->group(function () {
        Route::get('google', 'irAoGoogle')->name('google');
        Route::get('google/retorno', 'voltarDoGoogle')->name('google.retorno');
    });
});

Route::middleware(SoAdministrador::class)->group(function () {
    Route::post('sair', [EntradaController::class, 'sair'])->name('sair');
    Route::get('/', GeralController::class)->name('geral');
});
