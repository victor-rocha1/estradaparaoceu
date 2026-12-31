<?php

namespace App\Models;

use App\Enums\Estado;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

/**
 * A regra de publicação, igual para livros, capítulos, conteúdos e terços.
 * O site público consulta tudo por publicados(): é o único filtro de visibilidade.
 */
trait Publicavel
{
    protected function initializePublicavel(): void
    {
        $this->mergeCasts(['estado' => Estado::class, 'publicado_em' => 'datetime']);
        $this->attributes['estado'] ??= Estado::Rascunho->value;
    }

    #[Scope]
    protected function publicados(Builder $query): void
    {
        $query->where($this->qualifyColumn('estado'), Estado::Publicado);
    }

    public function publicado(): bool
    {
        return $this->estado === Estado::Publicado;
    }

    /** Salvar de novo o que já está no ar não muda a data: o destaque do Início não troca por uma correção. */
    public function publicar(string $revisor, ?User $por = null): void
    {
        $jaNoAr = $this->exists && $this->getOriginal('estado') === Estado::Publicado;

        $this->forceFill([
            'estado' => Estado::Publicado,
            'revisor' => $revisor,
            'publicado_em' => $jaNoAr ? $this->publicado_em : now(),
            'publicado_por' => $jaNoAr ? $this->publicado_por : $por?->id,
        ])->save();
    }

    /** Tira do site (ou mantém fora dele) sem apagar nada. */
    public function guardar(Estado $estado, ?string $revisor = null): void
    {
        $this->forceFill(['estado' => $estado, 'revisor' => $revisor])->save();
    }
}
