<?php

use App\Enums\Categoria;
use App\Http\Controllers\Painel\CapituloController;
use App\Http\Controllers\Painel\ConteudoController;
use App\Http\Controllers\Painel\EntradaController;
use App\Http\Controllers\Painel\FotoController;
use App\Http\Controllers\Painel\GeralController;
use App\Http\Controllers\Painel\InicioController;
use App\Http\Controllers\Painel\LivroController;
use App\Http\Controllers\Painel\OrdemController;
use App\Http\Controllers\Painel\TercoController;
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
    Route::get('fotos', FotoController::class)->name('fotos');
    Route::get('inicio', [InicioController::class, 'mostrar'])->name('inicio');
    Route::put('inicio', [InicioController::class, 'destacar']);
    Route::put('ordem/{lista}', OrdemController::class)->where('lista', 'inicio|tercos|[0-9]+')->name('ordem');

    Route::controller(LivroController::class)->prefix('biblia')->group(function () {
        Route::get('/', 'index')->name('livros');
        Route::get('{livro:slug}/livro', 'editar')->name('livros.editar');
        Route::put('{livro:slug}/livro', 'salvar')->name('livros.salvar');
    });

    Route::controller(CapituloController::class)->prefix('biblia/{livro:slug}')->name('capitulos')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'criar')->name('.criar');
        Route::get('novo', 'novo')->name('.novo');
        Route::get('{capitulo:numero}', 'editar')->whereNumber('capitulo')->name('.editar');
        Route::put('{capitulo:numero}', 'salvar')->whereNumber('capitulo')->name('.salvar');
    });

    Route::controller(TercoController::class)->prefix('tercos')->name('tercos')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'criar')->name('.criar');
        Route::get('novo', 'novo')->name('.novo');
        Route::get('{terco}', 'editar')->whereNumber('terco')->name('.editar');
        Route::put('{terco}', 'salvar')->whereNumber('terco')->name('.salvar');
    });

    // Jesus, Maria, santos, orações, Missa e reflexões: a mesma tela, com os campos de cada uma.
    Route::controller(ConteudoController::class)->prefix('{categoria}')->whereIn('categoria', array_column(Categoria::cases(), 'value'))->name('conteudos')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'criar')->name('.criar');
        Route::get('novo', 'novo')->name('.novo');
        Route::get('{conteudo}', 'editar')->whereNumber('conteudo')->name('.editar');
        Route::put('{conteudo}', 'salvar')->whereNumber('conteudo')->name('.salvar');
    });
});
