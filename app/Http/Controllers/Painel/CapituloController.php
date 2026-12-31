<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Site\BibliaController;
use App\Http\Requests\Painel\CapituloRequest;
use App\Models\Capitulo;
use App\Models\Livro;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CapituloController extends FichaController
{
    public function index(Livro $livro): View
    {
        return view('pages.painel.capitulos.lista', ['livro' => $livro, 'capitulos' => $livro->capitulos->each->setRelation('livro', $livro)]);
    }

    public function novo(Livro $livro): View
    {
        return $this->ficha($livro, new Capitulo);
    }

    public function editar(Livro $livro, Capitulo $capitulo): View
    {
        return $this->ficha($livro, $capitulo->load('passagens')->setRelation('livro', $livro));
    }

    public function criar(CapituloRequest $request, Livro $livro): Response
    {
        return $this->salvar($request, $livro, new Capitulo);
    }

    public function salvar(CapituloRequest $request, Livro $livro, Capitulo $capitulo): Response
    {
        return $this->concluir($request, $capitulo, function () use ($request, $capitulo) {
            $capitulo->fill($request->safe(['livro_id', 'numero', 'titulo', 'resumo']))->save();
            $capitulo->passagens()->delete();
            foreach (array_values($request->validated('passagens') ?? []) as $i => $passagem) {
                $capitulo->passagens()->create(['ordem' => $i + 1, 'titulo' => (string) ($passagem['titulo'] ?? '')] + $passagem);
            }
        }, fn (Capitulo $capitulo) => app(BibliaController::class)->paginaDoCapitulo($capitulo));
    }

    private function ficha(Livro $livro, Capitulo $capitulo): View
    {
        return view('pages.painel.capitulos.ficha', ['livro' => $livro, 'item' => $capitulo, 'livros' => Livro::orderBy('testamento')->orderBy('ordem')->pluck('nome', 'id')]);
    }
}
