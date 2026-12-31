<?php

namespace App\Http\Controllers\Site;

use App\Enums\Categoria;
use App\Http\Controllers\Controller;
use App\Models\Conteudo;
use App\Models\GrupoMisterios;
use App\Models\Secao;
use App\Models\Terco;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Jesus, Maria, santos, orações, Missa e reflexões. */
class ConteudoController extends Controller
{
    private const RELACOES = ['secao.misterios', 'acontecimento', 'santo', 'marcas', 'momento', 'foto'];

    public function jesus(): View
    {
        $secoes = $this->secoes(Categoria::Jesus);

        return view('pages.jesus', ['secoes' => $secoes, 'etapas' => $secoes->filter->etapa()->values()]);
    }

    public function maria(): View
    {
        return view('pages.maria', [
            'secoes' => $this->secoes(Categoria::Maria),
            'terco' => Terco::publicados()->firstWhere('slug', 'santo-terco'),
            'hoje' => GrupoMisterios::deHoje(),
        ]);
    }

    public function santos(): View
    {
        $secoes = $this->secoes(Categoria::Santos);
        $todos = $secoes->flatMap->conteudos;
        // Marca de um santo só não vira filtro: ele já está à vista, com a marca escrita no cartão.
        $filtros = $todos->flatMap->marcas->unique('id')->sortBy('ordem')
            ->mapWithKeys(fn ($m) => [$m->slug => [$m->nome, $todos->filter(fn ($s) => $s->marcas->contains($m))->count()]])
            ->filter(fn (array $filtro) => $filtro[1] > 1);
        if ($apostolos = $secoes->get('apostolos')?->conteudos->count()) {
            $filtros->prepend(['Apóstolos', $apostolos], 'apostolos');
        }

        return view('pages.santos', ['secoes' => $secoes, 'todos' => $todos, 'filtros' => $filtros->prepend(['Todos', $todos->count()], 'todos')]);
    }

    public function oracoes(): View
    {
        return view('pages.oracoes', ['secoes' => $this->secoes(Categoria::Oracoes), 'tercos' => Terco::orderBy('ordem')->get()]);
    }

    public function missa(): View
    {
        $secoes = $this->secoes(Categoria::Missa);

        return view('pages.missa', ['partes' => $secoes->filter->parteDaMissa(), 'assuntos' => $secoes->reject->parteDaMissa()]);
    }

    public function reflexoes(): View
    {
        return view('pages.reflexoes', ['reflexoes' => $this->secoes(Categoria::Reflexoes)->flatMap->conteudos]);
    }

    public function ler(string $slug): View|RedirectResponse
    {
        $categoria = Categoria::from(request()->segment(1));
        if ($categoria === Categoria::Oracoes && $terco = Terco::firstWhere('slug', $slug)) {
            return $terco->publicado() ? $this->paginaDoTerco($terco) : view('pages.em-breve', ['titulo' => $terco->titulo, 'editar' => $terco->urlNoPainel()]);
        }

        $conteudo = Conteudo::publicados()->where('categoria', $categoria)->where('slug', $slug)->with(self::RELACOES)->firstOrFail();

        return $categoria === Categoria::Missa && $conteudo->secao->parteDaMissa()
            ? redirect($conteudo->url())
            : $this->paginaDeLeitura($conteudo);
    }

    /** Também é a prévia do painel. */
    public function paginaDoTerco(Terco $terco): View
    {
        // Os grupos vêm na ordem da semana, só com os mistérios que já têm acontecimento publicado.
        $grupos = $terco->slug !== 'santo-terco' ? collect() : $this->secoes(Categoria::Jesus)->filter->misterios
            ->each(fn (Secao $s) => $s->setRelation('conteudos', $s->conteudos->filter(fn (Conteudo $c) => $c->acontecimento?->misterio)->sortBy('acontecimento.misterio')))
            ->filter(fn (Secao $s) => $s->conteudos->isNotEmpty())
            ->sortBy(fn (Secao $s) => $s->misterios->primeiroDia());

        return view('pages.terco', ['terco' => $terco, 'grupos' => $grupos, 'oracoes' => $terco->oracoes()->publicados()->with('secao')->get()]);
    }

    /** Também é a prévia do painel. */
    public function paginaDeLeitura(Conteudo $conteudo): View
    {
        $conteudo->loadMissing(self::RELACOES);

        return view('pages.leitura', ['item' => $conteudo] + $this->vizinhos($conteudo));
    }

    /** @return array{posicao: ?int, total: int, anterior: ?Conteudo, proximo: ?Conteudo} */
    private function vizinhos(Conteudo $conteudo): array
    {
        if (! $conteudo->secao->emSequencia()) {
            return ['posicao' => null, 'total' => 0, 'anterior' => null, 'proximo' => null];
        }

        // A vida de Jesus é uma sequência só, que atravessa as quatro etapas.
        $lista = $this->secoes($conteudo->categoria)
            ->filter(fn (Secao $s) => $conteudo->secao->etapa() ? $s->etapa() : $s->is($conteudo->secao))
            ->flatMap->conteudos->values();
        $i = $lista->search(fn (Conteudo $c) => $c->is($conteudo));

        return ['posicao' => $i + 1, 'total' => $lista->count(), 'anterior' => $lista->get($i - 1), 'proximo' => $lista->get($i + 1)];
    }

    /** @return Collection<string, Secao> grupos da categoria, só com o que está publicado */
    private function secoes(Categoria $categoria): Collection
    {
        $secoes = Secao::where('categoria', $categoria)->orderBy('ordem')->with('misterios')
            ->with(['conteudos' => fn ($q) => $q->publicados()->with(array_diff(self::RELACOES, ['secao.misterios']))])->get();

        return $secoes->each(fn (Secao $s) => $s->conteudos->each->setRelation('secao', $s))->keyBy('slug');
    }
}
