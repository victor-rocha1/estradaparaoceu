<?php

namespace App\Console\Commands;

use App\Support\CopiaDeSeguranca;
use Illuminate\Console\Command;
use Throwable;

class CopiaRestaurar extends Command
{
    protected $signature = 'copia:restaurar {arquivo : caminho do .zip} {--sim : não pergunta}';

    protected $description = 'Troca o banco e as fotos pelos de uma cópia de segurança';

    public function handle(): int
    {
        if (! $this->option('sim') && ! $this->confirm('O banco e as fotos de agora serão trocados pelos da cópia. Continuar?')) {
            return self::FAILURE;
        }
        try {
            CopiaDeSeguranca::restaurar($this->argument('arquivo'));
        } catch (Throwable $erro) {
            report($erro);
            $this->error($erro->getMessage());
            $this->line('Se a troca já tinha começado, o estado anterior está na cópia mais nova de '.config('copia.pasta').'.');

            return self::FAILURE;
        }
        $this->info('Cópia restaurada. O estado anterior ficou em '.config('copia.pasta').'.');

        return self::SUCCESS;
    }
}
