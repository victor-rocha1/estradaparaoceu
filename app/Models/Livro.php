<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Livro extends Model
{
    use Publicavel;

    public const TESTAMENTOS = ['AT' => 'Antigo Testamento', 'NT' => 'Novo Testamento'];

    protected $fillable = ['slug', 'nome', 'testamento', 'ordem', 'resumo'];

    /** Capítulos seguem o número. */
    public function capitulos(): HasMany
    {
        return $this->hasMany(Capitulo::class)->orderBy('numero');
    }

    public function url(): string
    {
        return route('biblia.livro', $this->slug);
    }

    public function nomeNoPainel(): string
    {
        return $this->nome;
    }

    /** A edição do próprio livro. Os capítulos ficam em painel.capitulos. */
    public function urlNoPainel(): string
    {
        return route('painel.livros.editar', $this->slug);
    }
}
