<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrupoMisterios extends Model
{
    protected $table = 'grupos_misterios';

    protected $primaryKey = 'secao_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['nome', 'dias'];

    private const DIAS = ['seg' => 'segunda', 'ter' => 'terça', 'qua' => 'quarta', 'qui' => 'quinta', 'sex' => 'sexta', 'sab' => 'sábado', 'dom' => 'domingo'];

    /** "segunda e sábado" */
    public function diasPorExtenso(): string
    {
        return collect(self::DIAS)->only(explode(',', $this->dias))->join(', ', ' e ');
    }

    /** Posição do primeiro dia na semana, para pôr os grupos em ordem. */
    public function primeiroDia(): int
    {
        return (int) min(array_map(fn (string $dia) => array_search($dia, array_keys(self::DIAS), true), explode(',', $this->dias)));
    }

    public static function deHoje(): ?self
    {
        return self::all()->first->rezadoHoje();
    }

    public function rezadoHoje(): bool
    {
        return in_array(['dom', 'seg', 'ter', 'qua', 'qui', 'sex', 'sab'][now()->dayOfWeek], explode(',', $this->dias), true);
    }

    /** "mistério gozoso", a partir de "Mistérios gozosos" */
    public function noSingular(): string
    {
        return rtrim(str_replace('Mistérios', 'mistério', $this->nome), 's');
    }
}
