<?php

namespace App\Console\Commands;

use App\Support\CopiaDeSeguranca;
use Illuminate\Console\Command;
use Throwable;

class CopiaDiaria extends Command
{
    protected $signature = 'copia:diaria {--so-aqui : guarda só na hospedagem, sem enviar para fora}';

    protected $description = 'Copia o banco e as fotos e guarda fora da hospedagem';

    public function handle(): int
    {
        try {
            $this->option('so-aqui') ? CopiaDeSeguranca::criar() : CopiaDeSeguranca::diaria();
        } catch (Throwable $erro) {
            $this->error($erro->getMessage());

            return self::FAILURE;
        }
        $this->info('Cópia de segurança pronta.');

        return self::SUCCESS;
    }
}
