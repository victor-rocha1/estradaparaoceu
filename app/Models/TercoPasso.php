<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TercoPasso extends Model
{
    protected $table = 'terco_passos';

    public $timestamps = false;

    protected $fillable = ['ordem', 'quando', 'faz', 'conta'];
}
