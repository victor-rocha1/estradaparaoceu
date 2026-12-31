<?php

namespace App\Http\Controllers\Painel;

use App\Enums\Categoria;
use App\Http\Controllers\Site\ConteudoController as Site;
use App\Http\Requests\Painel\TercoRequest;
use App\Models\Conteudo;
use App\Models\Terco;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class TercoController extends FichaController
{
    public function index(): View
    {
        return view('pages.painel.tercos.lista', ['tercos' => Terco::orderBy('ordem')->orderBy('id')->get()]);
    }

    public function novo(): View
    {
        return $this->ficha(new Terco);
    }

    public function editar(Terco $terco): View
    {
        return $this->ficha($terco);
    }

    public function criar(TercoRequest $request): Response
    {
        return $this->salvar($request, new Terco);
    }

    public function salvar(TercoRequest $request, Terco $terco): Response
    {
        return $this->concluir($request, $terco, function () use ($request, $terco) {
            if (! $terco->exists) {
                $terco->slug = Conteudo::slugLivre(Categoria::Oracoes, $request->validated('titulo'));
                $terco->ordem = Terco::max('ordem') + 1;
            }
            $terco->fill($request->safe(['titulo', 'duracao', 'chamada', 'introducao', 'dica_titulo', 'dica_texto']))->save();

            // As partes são gravadas de novo, na ordem em que estão na tela.
            $terco->passos()->delete();
            $terco->passos()->createMany($this->emOrdem($request->validated('passos'), ['quando', 'faz']));
            $terco->meditacoes()->delete();
            $terco->meditacoes()->createMany($this->emOrdem($request->validated('meditacoes'), ['titulo', 'texto']));

            $escolhidas = $this->oracoes()->whereIn('id', $request->validated('oracoes') ?? [])->values();
            $terco->oracoes()->sync($escolhidas->mapWithKeys(fn (Conteudo $o, int $i) => [$o->id => ['ordem' => $i + 1]]));
        }, fn (Terco $terco) => app(Site::class)->paginaDoTerco($terco));
    }

    /** No rascunho, o que o banco não aceita vazio vira texto em branco. */
    private function emOrdem(?array $partes, array $obrigatorios): array
    {
        return array_map(function (array $parte, int $i) use ($obrigatorios) {
            foreach ($obrigatorios as $campo) {
                $parte[$campo] = (string) ($parte[$campo] ?? '');
            }

            return ['ordem' => $i + 1] + $parte;
        }, array_values($partes ?? []), array_keys(array_values($partes ?? [])));
    }

    /** @return Collection<int, Conteudo> na mesma ordem da página Orações */
    private function oracoes(): Collection
    {
        return Conteudo::where('categoria', Categoria::Oracoes)->with('secao')->orderBy('ordem')->orderBy('id')->get()->sortBy('secao.ordem')->values();
    }

    private function ficha(Terco $terco): View
    {
        return view('pages.painel.tercos.ficha', ['item' => $terco, 'oracoes' => $this->oracoes()]);
    }
}
