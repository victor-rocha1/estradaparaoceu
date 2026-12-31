<?php

namespace Tests;

use App\Enums\Estado;
use App\Models\Capitulo;
use App\Models\Conteudo;
use App\Models\Livro;
use App\Models\Secao;
use App\Models\Terco;
use App\Models\User;

/** Cria o mínimo para um teste. O estado padrão é publicado, porque é o que o site mostra. */
trait Fabrica
{
    protected function admin(array $mudar = []): User
    {
        $user = new User;
        $user->forceFill($mudar + ['name' => 'Victor Rocha', 'email' => 'dono@exemplo.com', 'google_id' => 'g-1', 'papel' => 'admin', 'ativo' => true])->save();

        return $user->fresh();
    }

    protected function livro(string $nome = 'Tobias', string $testamento = 'AT', Estado $estado = Estado::Rascunho, array $mais = []): Livro
    {
        $livro = Livro::firstOrNew(['slug' => str($nome)->slug()->toString()], $mais + ['nome' => $nome, 'testamento' => $testamento, 'ordem' => 1]);

        return $this->noEstado($livro, $estado);
    }

    protected function capitulo(int $numero = 14, Estado $estado = Estado::Publicado, array $mais = [], ?Livro $livro = null): Capitulo
    {
        $livro ??= Livro::firstWhere('slug', 'tobias') ?? $this->livro();
        $capitulo = $this->noEstado(new Capitulo($mais + ['livro_id' => $livro->id, 'numero' => $numero, 'titulo' => "Título do capítulo $numero", 'resumo' => "Resumo do capítulo $numero"]), $estado);
        $capitulo->passagens()->create(['ordem' => 1, 'versiculos' => '1-11', 'titulo' => 'Passagem um', 'resumo' => 'Resumo da passagem', 'explicacao' => 'Explicação da passagem', 'catecismo' => 'CIC 1472: trecho', 'complemento' => 'Final da explicação']);

        return $capitulo;
    }

    protected function secao(string $categoria, string $slug, ?string $nome = null): Secao
    {
        return Secao::firstOrCreate(compact('categoria', 'slug'), ['nome' => $nome ?? str($slug)->headline()->toString(), 'ordem' => Secao::where('categoria', $categoria)->count() + 1]);
    }

    protected function conteudo(string $categoria, string $secao, string $titulo, Estado $estado = Estado::Publicado, array $mais = []): Conteudo
    {
        return $this->noEstado(new Conteudo($mais + [
            'secao_id' => $this->secao($categoria, $secao)->id, 'categoria' => $categoria,
            'slug' => str($titulo)->slug()->toString(), 'titulo' => $titulo, 'texto' => "Texto de $titulo",
        ]), $estado);
    }

    protected function terco(string $slug = 'santo-terco', string $titulo = 'O Santo Terço', Estado $estado = Estado::Publicado, array $mais = []): Terco
    {
        return $this->noEstado(new Terco($mais + compact('slug', 'titulo')), $estado);
    }

    private function noEstado($item, Estado $estado)
    {
        $estado === Estado::Publicado ? $item->publicar('Pe. Revisor') : $item->guardar($estado);

        return $item;
    }
}
