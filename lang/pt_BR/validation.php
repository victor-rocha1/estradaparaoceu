<?php

/* As mensagens aparecem ao lado do campo, por isso não repetem o nome dele. */
return [
    'required' => 'Preencha este campo.',
    'required_with' => 'Preencha este campo.',
    'string' => 'Use só texto.',
    'integer' => 'Informe um número inteiro.',
    'boolean' => 'Escolha sim ou não.',
    'array' => 'Lista inválida. Recarregue a página e tente de novo.',
    'in' => 'Escolha uma opção da lista.',
    'exists' => 'Escolha uma opção da lista.',
    'unique' => 'Já existe um item com este valor.',
    'regex' => 'Formato inválido.',
    'image' => 'Envie uma imagem JPG, PNG ou WebP.',
    'mimes' => 'Envie um arquivo :values.',
    'uploaded' => 'A foto não chegou inteira. Tente de novo.',
    'dimensions' => 'O tamanho desta imagem não serve.',
    'between' => [
        'numeric' => 'Use um número de :min a :max.',
        'string' => 'Use de :min a :max letras.',
    ],
    'min' => [
        'numeric' => 'O menor valor é :min.',
        'string' => 'Use pelo menos :min letras.',
        'array' => 'Inclua pelo menos :min.',
    ],
    'max' => [
        'numeric' => 'O maior valor é :max.',
        'string' => 'Use no máximo :max letras.',
        'array' => 'Use no máximo :max.',
        'file' => 'O arquivo passa do limite de :max KB.',
    ],
];
