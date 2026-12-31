<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Capitulo;
use App\Models\Livro;
use Illuminate\View\View;

class BibliaController extends Controller
{
    public function index(): View
    {
        $livros = Livro::withCount(['capitulos as publicados_count' => fn ($q) => $q->publicados()])
            ->with(['capitulos' => fn ($q) => $q->publicados()->select('id', 'livro_id', 'numero')])
            ->orderByRaw('publicados_count = 0')->orderBy('ordem')->get();

        return view('pages.biblia.index', ['grupos' => $livros->groupBy('testamento')->sortKeys()]);
    }

    public function livro(Livro $livro): View
    {
        abort_unless($livro->capitulos()->publicados()->exists(), 404);

        return $this->paginaDoLivro($livro);
    }

    public function capitulo(Livro $livro, int $numero): View
    {
        return $this->paginaDoCapitulo($livro->capitulos()->publicados()->where('numero', $numero)->firstOrFail()->setRelation('livro', $livro));
    }

    /** Também é a prévia do painel. */
    public function paginaDoLivro(Livro $livro): View
    {
        return view('pages.biblia.livro', ['livro' => $livro, 'capitulos' => $livro->capitulos()->publicados()->get()->each->setRelation('livro', $livro)]);
    }

    /** Também é a prévia do painel. */
    public function paginaDoCapitulo(Capitulo $capitulo): View
    {
        $vizinhos = $capitulo->livro->capitulos()->publicados()->get()->each->setRelation('livro', $capitulo->livro);

        return view('pages.biblia.capitulo', [
            'capitulo' => $capitulo->loadMissing(['livro', 'passagens']),
            'anterior' => $vizinhos->where('numero', '<', $capitulo->numero)->last(),
            'proximo' => $vizinhos->where('numero', '>', $capitulo->numero)->first(),
        ]);
    }
}
