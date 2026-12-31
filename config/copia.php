<?php

/* Cópia de segurança diária do banco e das fotos. */
return [

    // Onde ela é guardada, fora da hospedagem: "copias_s3" (config/filesystems.php) ou vazio, enquanto não houver destino.
    'destino' => env('COPIA_DESTINO') ?: null,

    // Quem recebe o e-mail quando a cópia falha.
    'aviso' => env('COPIA_AVISO') ?: env('ADMIN_EMAIL'),

    // Cópias que ficam também na hospedagem, para uma volta rápida.
    'pasta' => storage_path('app/copias'),
    'manter_aqui' => 3,

    // Dias que uma cópia fica guardada no destino.
    'manter_dias' => 30,

];
