<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** O primeiro administrador, com o e-mail do .env. Entra com a conta Google desse e-mail. */
class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        $email = Str::lower(trim((string) config('painel.admin.email')));
        if ($email === '') {
            $this->command?->warn('ADMIN_EMAIL está vazio no .env: nenhum administrador foi criado.');

            return;
        }

        User::firstOrCreate(['email' => $email], ['name' => config('painel.admin.nome') ?: 'Administrador']);
    }
}
