<?php

use App\Models\User;

// Só há uma porta: a conta Google de quem está em users. Não existe senha nem recuperação de senha.
return [

    'defaults' => ['guard' => 'web', 'passwords' => null],

    'guards' => [
        'web' => ['driver' => 'session', 'provider' => 'users'],
    ],

    'providers' => [
        'users' => ['driver' => 'eloquent', 'model' => User::class],
    ],

];
