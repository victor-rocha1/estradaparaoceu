<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email'];

    protected $hidden = ['google_id', 'remember_token'];

    protected function casts(): array
    {
        return ['ativo' => 'boolean', 'ultimo_acesso_em' => 'datetime'];
    }

    /** Só o administrador ativo usa o painel. O papel "revisor" existe no banco, mas ainda não tem acesso. */
    public function podeUsarPainel(): bool
    {
        return $this->ativo && $this->papel === 'admin';
    }
}
