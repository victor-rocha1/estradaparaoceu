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

    /** O texto do botão que cria um item. */
    public function novo(): string
    {
        return match ($this) {
            self::Santos => 'Novo santo',
            self::Oracoes => 'Nova oração',
            self::Missa => 'Novo momento',
            self::Reflexoes => 'Nova reflexão',
            default => 'Novo conteúdo',
        };
    }
}
