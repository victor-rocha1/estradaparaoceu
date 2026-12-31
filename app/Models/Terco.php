<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Terco extends Model
{
    use Publicavel;

    /** Partes do desenho que um passo pode acender. */
    public const CONTAS = [
        'cruz' => 'Cruz',
        'g1' => 'Primeira conta grande',
        'p3' => 'As três contas pequenas',
        'g2' => 'Conta grande antes da medalha',
        'medalha' => 'Medalha',
        'dezena' => 'Primeira dezena',
        'resto' => 'Outras dezenas',
        'demais' => 'Contas grandes entre as dezenas',
    ];

    protected $fillable = ['slug', 'titulo', 'duracao', 'chamada', 'introducao', 'dica_titulo', 'dica_texto', 'ordem'];

    public function passos(): HasMany
    {
        return $this->hasMany(TercoPasso::class)->orderBy('ordem');
    }

    public function meditacoes(): HasMany
    {
        return $this->hasMany(TercoMeditacao::class)->orderBy('ordem');
    }

    public function oracoes(): BelongsToMany
    {
        return $this->belongsToMany(Conteudo::class, 'terco_oracoes')->withPivot('ordem')->orderByPivot('ordem');
    }

    public function url(): string
    {
        return route('oracoes.ler', $this->slug);
    }

    public function nomeNoPainel(): string
    {
        return $this->titulo;
    }

    public function detalheNoPainel(): string
    {
        return (string) $this->chamada;
    }

    public function urlNoPainel(): string
    {
        return $this->exists ? route('painel.tercos.editar', $this->id) : route('painel.tercos');
    }
}
