<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santo extends Model
{
    protected $table = 'santos';

    protected $primaryKey = 'conteudo_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['festa', 'epoca'];
}
