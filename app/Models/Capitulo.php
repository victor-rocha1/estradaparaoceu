<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Capitulo extends Model
{
    use Publicavel;

    protected $fillable = ['livro_id', 'numero', 'titulo', 'resumo'];

    protected $casts = ['numero' => 'integer'];

    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class);
    }

    public function passagens(): HasMany
    {
        return $this->hasMany(Passagem::class)->orderBy('ordem');
    }

    /** "Tobias 14" */
    public function nome(): string
    {
        return $this->livro->nome.' '.$this->numero;
    }

    public function url(): string
    {
        return route('biblia.capitulo', [$this->livro->slug, $this->numero]);
    }

    public function nomeNoPainel(): string
    {
        return $this->nome();
    }

    public function detalheNoPainel(): string
    {
        return $this->titulo;
    }

    public function urlNoPainel(): string
    {
        return route('painel.capitulos.editar', [$this->livro->slug, $this->numero]);
    }
}
