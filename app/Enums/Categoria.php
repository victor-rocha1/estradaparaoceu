<?php

namespace App\Enums;

/** As seis categorias que dividem a tabela conteudos. */
enum Categoria: string
{
    case Jesus = 'jesus';
    case Maria = 'maria';
    case Santos = 'santos';
    case Oracoes = 'oracoes';
    case Missa = 'missa';
    case Reflexoes = 'reflexoes';

    public function nome(): string
    {
        return match ($this) {
            self::Jesus => 'Jesus',
            self::Maria => 'Maria',
            self::Santos => 'Santos',
            self::Oracoes => 'Orações',
            self::Missa => 'Missa',
            self::Reflexoes => 'Reflexões',
        };
    }
}
