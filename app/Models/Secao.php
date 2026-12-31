<?php

namespace App\Models;

use App\Enums\Categoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** Um grupo dentro da categoria: Infância, Dogmas, Apóstolos, Ritos iniciais. */
class Secao extends Model
{
    protected $table = 'secoes';

    public $timestamps = false;

    protected $fillable = ['categoria', 'slug', 'nome', 'texto', 'referencia', 'ordem'];

    protected $casts = ['categoria' => Categoria::class];

    public function conteudos(): HasMany
    {
        return $this->hasMany(Conteudo::class)->orderBy('ordem')->orderBy('id');
    }

    /** Só nas etapas da vida de Jesus. */
    public function misterios(): HasOne
    {
        return $this->hasOne(GrupoMisterios::class);
    }

    /** As etapas da vida de Jesus são rezadas no Terço. */
    public function etapa(): bool
    {
        return $this->misterios !== null;
    }

    /** Leituras com "Anterior" e "Próximo": uma continua a outra. */
    public function emSequencia(): bool
    {
        return $this->etapa() || in_array($this->slug, ['escritura', 'apostolos'], true);
    }

    /** Os momentos da celebração ficam na página da Missa; cores e símbolos têm página própria. */
    public function parteDaMissa(): bool
    {
        return in_array($this->slug, ['ritos-iniciais', 'palavra', 'eucaristia', 'ritos-finais'], true);
    }
}
