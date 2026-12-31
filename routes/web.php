<?php

use App\Enums\Categoria;
use App\Http\Controllers\Site\BibliaController;
use App\Http\Controllers\Site\ConteudoController;
use App\Http\Controllers\Site\EnderecoController;
use App\Http\Controllers\Site\InicioController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');

Route::controller(EnderecoController::class)->group(function () {
    Route::get('sitemap.xml', 'sitemap');
    Route::get('robots.txt', 'robots');
    Route::get('compartilhar.jpg', 'compartilhar')->middleware('signed:relative')->name('compartilhar');
});

Route::controller(BibliaController::class)->prefix('biblia')->group(function () {
    Route::get('/', 'index')->name('biblia');
    Route::get('{livro:slug}', 'livro')->name('biblia.livro');
    Route::get('{livro:slug}/{numero}', 'capitulo')->whereNumber('numero')->name('biblia.capitulo');
});

// Cada categoria tem a sua página e um endereço por leitura: /jesus e /jesus/anunciacao.
Route::controller(ConteudoController::class)->group(function () {
    foreach (Categoria::cases() as $categoria) {
        Route::get($categoria->value, $categoria->value)->name($categoria->value);
        Route::get($categoria->value.'/{slug}', 'ler')->name($categoria->value.'.ler');
    }
});
