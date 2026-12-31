<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InicioCartao extends Model
{
    protected $table = 'inicio_cartoes';

    public $timestamps = false;

    protected $fillable = ['destino', 'titulo', 'texto', 'icone', 'ordem'];
}
