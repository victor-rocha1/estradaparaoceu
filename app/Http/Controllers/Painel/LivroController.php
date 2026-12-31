<?php

namespace App\Http\Controllers\Painel;

use App\Enums\Estado;
use App\Http\Controllers\Site\BibliaController;
use App\Http\Requests\Painel\LivroRequest;
use App\Models\Livro;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class LivroController extends FichaController
{
    public function index(): View
    {
        $livros = Livro::withCount(['capitulos', 'capitulos as publicados_count' => fn ($q) => $q->where('estado', Estado::Publicado)])
            ->orderBy('testamento')->orderBy('ordem')->get();

        return view('pages.painel.livros.lista', ['livros' => $livros, 'grupos' => $livros->groupBy('testamento')]);
    }

    public function editar(Livro $livro): View
    {
        return view('pages.painel.livros.ficha', ['item' => $livro]);
    }

    public function salvar(LivroRequest $request, Livro $livro): Response
    {
        return $this->concluir($request, $livro,
            fn () => $livro->fill($request->safe(['nome', 'testamento', 'resumo']))->save(),
            fn (Livro $livro) => app(BibliaController::class)->paginaDoLivro($livro));
    }
}
