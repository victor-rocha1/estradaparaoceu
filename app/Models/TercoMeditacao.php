<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TercoMeditacao extends Model
{
    protected $table = 'terco_meditacoes';

    public $timestamps = false;

    protected $fillable = ['ordem', 'titulo', 'referencia', 'texto'];
}
