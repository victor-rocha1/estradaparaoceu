<?php

namespace App\Enums;

enum Estado: string
{
    case Rascunho = 'rascunho';
    case Revisao = 'revisao';
    case Publicado = 'publicado';

    public function nome(): string
    {
        return match ($this) {
            self::Rascunho => 'Rascunho',
            self::Revisao => 'Em revisão',
            self::Publicado => 'Publicado',
        };
    }
}
