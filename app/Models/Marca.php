<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Filtro da página Santos. */
class Marca extends Model
{
    public $timestamps = false;

    protected $fillable = ['slug', 'nome', 'ordem'];
}
