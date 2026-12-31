<?php

namespace App\Http\Controllers\Painel;

use App\Enums\Categoria;
use App\Enums\Estado;
use App\Http\Controllers\Controller;
use App\Models\Capitulo;
use App\Models\Conteudo;
use App\Models\Terco;
use App\Support\CopiaDeSeguranca;
use Illuminate\View\View;

class GeralController extends Controller
{
    private const POR_GRUPO = 3;

    public function __invoke(): View
    {
        $pendentes = Capitulo::with('livro')->where('estado', '!=', Estado::Publicado)->latest('updated_at')->latest('id')->get()
            ->groupBy(fn (Capitulo $c) => $c->livro->nome)
            ->map(fn ($itens, $nome) => ['nome' => $nome, 'url' => route('painel.capitulos', $itens[0]->livro->slug), 'itens' => $itens])->values();

        $conteudos = Conteudo::with(['secao', 'santo'])->where('estado', '!=', Estado::Publicado)->orderBy('ordem')->orderBy('id')->get()->groupBy(fn (Conteudo $c) => $c->categoria->value);
        foreach (Categoria::cases() as $categoria) {
            if ($itens = $conteudos->get($categoria->value)) {
                $pendentes->push(['nome' => $categoria->nome(), 'url' => route('painel.conteudos', $categoria), 'itens' => $itens]);
            }
        }

        // Os terços já nascem na lista, vazios: só contam depois de começados.
        $tercos = Terco::where('estado', '!=', Estado::Publicado)->orderBy('ordem')
            ->where(fn ($q) => $q->where('estado', Estado::Revisao)->orWhereNotNull('introducao')->orWhereHas('passos'))->get();
        if ($tercos->isNotEmpty()) {
            $pendentes->push(['nome' => 'Terços', 'url' => route('painel.tercos'), 'itens' => $tercos]);
        }

        $noAr = Capitulo::publicados()->with('livro')->latest('publicado_em')->take(6)->get()
            ->concat(Conteudo::publicados()->with(['secao', 'santo'])->latest('publicado_em')->take(6)->get())
            ->concat(Terco::publicados()->latest('publicado_em')->take(6)->get())
            ->sortByDesc('publicado_em')->take(6);

        return view('pages.painel.geral', ['pendentes' => $pendentes, 'porGrupo' => self::POR_GRUPO, 'noAr' => $noAr, 'avisoDaCopia' => app()->isProduction() ? CopiaDeSeguranca::aviso() : null]);
    }
}
