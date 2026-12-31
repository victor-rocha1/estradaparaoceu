<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** O que o site precisa para nascer. Rodar de novo não duplica nem desfaz o que foi editado no painel. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdministradorSeeder::class,
            EstruturaSeeder::class,
            TextosEmRevisaoSeeder::class,
        ]);
    }
}
