<?php

namespace App\Http\Controllers\Painel;

use App\Enums\Categoria;
use App\Http\Controllers\Site\ConteudoController as Site;
use App\Http\Requests\Painel\ConteudoRequest;
use App\Models\Conteudo;
use App\Models\Foto;
use App\Models\Marca;
use App\Models\Secao;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ConteudoController extends FichaController
{
    public function index(Categoria $categoria): View
    {
        $secoes = Secao::where('categoria', $categoria)->orderBy('ordem')->with(['conteudos', 'conteudos.santo', 'conteudos.foto'])->get();
        $secoes->each(fn (Secao $s) => $s->conteudos->each->setRelation('secao', $s));

        return view('pages.painel.conteudos.lista', ['categoria' => $categoria, 'secoes' => $secoes]);
    }

    public function novo(Categoria $categoria): View
    {
        return $this->ficha($categoria, new Conteudo(['categoria' => $categoria]));
    }

    public function editar(Categoria $categoria, Conteudo $conteudo): View
    {
        abort_unless($conteudo->categoria === $categoria, 404);

        return $this->ficha($categoria, $conteudo);
    }

    public function criar(ConteudoRequest $request, Categoria $categoria): Response
    {
        return $this->salvar($request, $categoria, new Conteudo(['categoria' => $categoria]));
    }

    public function salvar(ConteudoRequest $request, Categoria $categoria, Conteudo $conteudo): Response
    {
        return $this->concluir($request, $conteudo,
            fn () => $this->gravar($request, $conteudo),
            fn (Conteudo $c) => $categoria === Categoria::Missa && $c->secao->parteDaMissa() ? app(Site::class)->missa() : app(Site::class)->paginaDeLeitura($c));
    }

    private function gravar(ConteudoRequest $request, Conteudo $conteudo): void
    {
        $dados = $request->validated();
        $secao = $request->secao();

        if (! $conteudo->exists) {
            $conteudo->slug = Conteudo::slugLivre($conteudo->categoria, $dados['titulo']);
        }
        if ($conteudo->secao_id !== $secao->id) {
            $conteudo->ordem = Conteudo::where('secao_id', $secao->id)->max('ordem') + 1;
        }
        $conteudo->fill($request->safe($conteudo->getFillable()))->save();
        $conteudo->setRelation('secao', $secao);

        // O que é próprio de cada categoria fica em tabela separada.
        if ($conteudo->categoria === Categoria::Santos) {
            $conteudo->santo()->updateOrCreate([], ['festa' => (string) ($dados['festa'] ?? ''), 'epoca' => $dados['epoca'] ?? null]);
            $conteudo->marcas()->sync($dados['marcas'] ?? []);
            $this->gravarFoto($request, $conteudo);
        }
        if ($conteudo->categoria === Categoria::Jesus) {
            $secao->etapa()
                ? $conteudo->acontecimento()->updateOrCreate([], $request->safe(['misterio', 'fruto']))
                : $conteudo->acontecimento()->delete();
        }
        if ($conteudo->categoria === Categoria::Missa) {
            $secao->parteDaMissa()
                ? $conteudo->momento()->updateOrCreate([], $request->safe(['posicao', 'sacerdote', 'povo']))
                : $conteudo->momento()->delete();
        }
    }

    private function gravarFoto(ConteudoRequest $request, Conteudo $conteudo): void
    {
        $antiga = $conteudo->foto;
        [$credito, $descricao] = [(string) $request->validated('foto_credito'), (string) $request->validated('foto_descricao')];

        if ($webp = $request->foto()) {
            $conteudo->foto()->associate(Foto::guardar($webp, $credito, $descricao, previa: $request->acao() === 'ver'))->save();
        } elseif ($request->boolean('tirar_foto')) {
            $conteudo->foto()->dissociate()->save();
        } else {
            $antiga?->update(['credito' => $credito, 'descricao' => $descricao]);

            return;
        }
        // Só depois de tudo gravado: se algo falhar, a foto antiga continua no lugar.
        DB::afterCommit(fn () => $antiga?->apagar());
    }

    private function ficha(Categoria $categoria, Conteudo $item): View
    {
        return view('pages.painel.conteudos.ficha', [
            'categoria' => $categoria,
            'item' => $item,
            'secoes' => Secao::where('categoria', $categoria)->orderBy('ordem')->with('misterios')->get(),
            'marcas' => $categoria === Categoria::Santos ? Marca::orderBy('ordem')->get() : collect(),
            'rotulos' => $categoria === Categoria::Reflexoes ? Conteudo::where('categoria', $categoria)->whereNotNull('rotulo')->distinct()->orderBy('rotulo')->pluck('rotulo') : collect(),
        ]);
    }
}
