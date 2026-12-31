<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Foto extends Model
{
    protected $fillable = ['arquivo', 'descricao', 'credito', 'posicao'];

    protected $attributes = ['posicao' => '50% 20%'];

    public function url(): string
    {
        return asset('storage/'.$this->arquivo);
    }

    public function conteudos(): HasMany
    {
        return $this->hasMany(Conteudo::class);
    }
}
