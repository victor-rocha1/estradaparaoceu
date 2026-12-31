<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Passagem extends Model
{
    protected $table = 'passagens';

    public $timestamps = false;

    protected $touches = ['capitulo'];

    protected $fillable = ['ordem', 'versiculos', 'titulo', 'resumo', 'explicacao', 'catecismo', 'complemento'];

    public function capitulo(): BelongsTo
    {
        return $this->belongsTo(Capitulo::class);
    }
}
