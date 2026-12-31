<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** O estudo em destaque no Início. Uma linha só. */
class InicioDestaque extends Model
{
    protected $table = 'inicio_destaque';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['id', 'capitulo_id'];

    public function capitulo(): BelongsTo
    {
        return $this->belongsTo(Capitulo::class);
    }

    /** O capítulo escolhido, se ainda estiver no ar; senão, o publicado mais recente. */
    public static function atual(): ?Capitulo
    {
        $escolhido = self::query()->value('capitulo_id');

        return ($escolhido ? Capitulo::publicados()->with('livro')->find($escolhido) : null)
            ?? Capitulo::publicados()->with('livro')->latest('publicado_em')->latest('id')->first();
    }
}
