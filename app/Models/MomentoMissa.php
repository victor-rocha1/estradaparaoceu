<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MomentoMissa extends Model
{
    protected $table = 'momentos_missa';

    protected $primaryKey = 'conteudo_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['posicao', 'sacerdote', 'povo'];
}
