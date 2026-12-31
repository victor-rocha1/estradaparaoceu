<?php

namespace App\Models;

use App\Enums\Categoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** Jesus, Maria, santos, orações, Missa e reflexões. O que é próprio de cada um fica em tabela 1 para 1. */
class Conteudo extends Model
{
    use Publicavel;

    protected $fillable = ['secao_id', 'categoria', 'slug', 'titulo', 'rotulo', 'referencia', 'marcador', 'chamada', 'rodape', 'citacao', 'texto', 'aplicacao', 'icone', 'link_destino', 'link_texto', 'foto_id', 'ordem'];

    protected $casts = ['categoria' => Categoria::class];

    public function secao(): BelongsTo
    {
        return $this->belongsTo(Secao::class);
    }

    public function foto(): BelongsTo
    {
        return $this->belongsTo(Foto::class);
    }

    public function santo(): HasOne
    {
        return $this->hasOne(Santo::class);
    }

    public function momento(): HasOne
    {
        return $this->hasOne(MomentoMissa::class);
    }

    public function acontecimento(): HasOne
    {
        return $this->hasOne(Acontecimento::class);
    }

    public function marcas(): BelongsToMany
    {
        return $this->belongsToMany(Marca::class, 'conteudo_marcas')->orderBy('ordem');
    }

    public function url(): string
    {
        return $this->categoria === Categoria::Missa && $this->secao->parteDaMissa()
            ? route('missa').'#'.$this->slug
            : route($this->categoria->value.'.ler', $this->slug);
    }
}
