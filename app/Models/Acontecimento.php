<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acontecimento extends Model
{
    protected $table = 'acontecimentos';

    protected $primaryKey = 'conteudo_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['misterio', 'fruto'];
}
