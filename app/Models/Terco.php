<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Terco extends Model
{
    use Publicavel;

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
}
