<?php

/*
| Textos fixos do site.
|
| null = pendente: o Victor escreve aqui, entre aspas. Fora da produção, a página mostra
| "Texto pendente" no lugar; em produção, o espaço simplesmente não aparece.
|
| Depois de mudar "cartoes", rode: php artisan db:seed
| No servidor, depois de mudar qualquer texto, rode: php artisan config:cache
|
| Os textos de Jesus, Maria e Missa vieram do protótipo e ainda precisam da revisão religiosa.
| Eles só aparecem quando a página tem algum conteúdo publicado.
*/

return [

    // ---- O Victor escreve ----

    'inicio' => [
        'frase' => null,
        'autor' => null,
        'apresentacao' => null,
    ],

    'cartoes' => [
        'biblia' => null,
        'jesus' => null,
        'maria' => null,
        'santos' => null,
        'oracoes' => null,
        'missa' => null,
        'reflexoes' => null,
    ],

    'biblia' => ['abertura' => null],
    'santos' => ['abertura' => null],
    'oracoes' => ['abertura' => null],
    'reflexoes' => ['abertura' => null],

    'rodape' => [
        'frase' => null,
        'autor' => null,
    ],

    // Descrição do site no Google e ao compartilhar o Início (até umas 150 letras).
    'descricao' => null,

    // ---- Vieram do protótipo, falta a revisão religiosa ----

    'jesus' => [
        'epigrafe' => '“Eu sou o caminho, a verdade e a vida.”',
        'referencia' => 'João 14,6',
        'abertura' => 'O Filho de Deus feito homem, morto e ressuscitado por nós. Toda a fé da Igreja começa n’Ele, e toda estrada para o céu passa por Ele.',
        'vida' => 'Da casa de Nazaré à glória do céu, na ordem dos acontecimentos. Escolha uma etapa e toque em uma parada para meditar.',
        'final' => 'Senhor Jesus Cristo, Filho de Deus, tende piedade de mim, pecador.',
        'final_origem' => 'Oração de Jesus, antiga tradição dos monges do deserto',
    ],

    'maria' => [
        'epigrafe' => '“Fazei tudo o que ele vos disser.”',
        'referencia' => 'João 2,5',
        'abertura' => 'Mãe de Deus e nossa Mãe. Tudo o que a Igreja ensina sobre Maria nasce de Cristo e conduz de volta a Ele.',
        'terco' => 'Contemplar a vida de Cristo com os olhos de Maria.',
        'final' => 'À vossa proteção recorremos, Santa Mãe de Deus. Não desprezeis as nossas súplicas em nossas necessidades, mas livrai-nos sempre de todos os perigos, ó Virgem gloriosa e bendita.',
        'final_origem' => 'Sub tuum praesidium, uma das mais antigas orações marianas',
    ],

    'missa' => [
        'abertura' => 'A Santa Missa passo a passo: o que acontece em cada momento, o que significa e o que respondemos.',
        'simbolos' => 'O que significam as cores, os objetos e os gestos que vemos na Santa Missa.',
    ],

];
