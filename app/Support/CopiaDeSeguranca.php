<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;
use ZipArchive;

/**
 * Banco e fotos em um .zip. O banco.sql de dentro é SQL comum e também abre no phpMyAdmin.
 * Feita em PHP porque a hospedagem não garante o mysqldump.
 */
class CopiaDeSeguranca
{
    /** Vão só com a estrutura: são temporárias, e a sessão é a chave de quem está no painel. */
    private const SEM_DADOS = ['sessions', 'cache', 'cache_locks'];

    /** Faz a cópia, envia para fora e apaga as vencidas. Se algo falhar, avisa e devolve o erro. */
    public static function diaria(): void
    {
        try {
            $arquivo = self::criar();
            self::enviar($arquivo);
            self::anotar(['ok' => now()->toIso8601String(), 'falha' => null]);
        } catch (Throwable $erro) {
            self::avisar($erro);

            throw $erro;
        }
    }

    /** Cria o .zip na própria hospedagem e devolve o caminho. */
    public static function criar(): string
    {
        $pasta = config('copia.pasta');
        File::ensureDirectoryExists($pasta, 0700);
        $arquivo = $pasta.'/estrada-'.now()->format('Y-m-d-His').'.zip';
        $sql = $pasta.'/banco-'.getmypid().'.sql';

        try {
            self::exportarBanco($sql);
            $zip = new ZipArchive;
            self::exigir($zip->open($arquivo, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true, 'Não foi possível criar o arquivo da cópia.');
            $zip->addFile($sql, 'banco.sql');
            $fotos = Storage::disk('public');
            foreach ($fotos->files('fotos') as $foto) {
                $zip->addFile($fotos->path($foto), $foto);
            }
            self::exigir($zip->close(), 'Não foi possível gravar o arquivo da cópia. Confira o espaço em disco.');
            self::conferir($arquivo);
        } finally {
            File::delete($sql);
        }

        $aqui = File::glob("$pasta/estrada-*.zip");
        File::delete(array_slice($aqui, 0, -config('copia.manter_aqui')));

        return $arquivo;
    }

    /** Põe de volta o banco e as fotos da cópia. O que existe agora é guardado antes. */
    public static function restaurar(string $arquivo): void
    {
        self::conferir($arquivo);
        // Lê antes de guardar o estado atual: a cópia pedida pode ser a mais antiga da pasta, que sairia na limpeza.
        $trabalho = config('copia.pasta').'/restaurar-'.getmypid();
        File::ensureDirectoryExists($trabalho, 0700);

        try {
            $zip = new ZipArchive;
            self::exigir($zip->open($arquivo) === true && $zip->extractTo($trabalho), 'Não foi possível abrir a cópia.');
            $zip->close();
            self::criar();

            // Sai tudo, inclusive tabela de uma versão mais nova, para a atualização seguinte poder criá-la de novo.
            Schema::dropAllTables();
            self::importarBanco("$trabalho/banco.sql");

            $fotos = Storage::disk('public');
            $daCopia = array_map(fn ($f) => 'fotos/'.$f->getFilename(), File::isDirectory("$trabalho/fotos") ? File::files("$trabalho/fotos") : []);
            foreach ($daCopia as $foto) {
                $fotos->put($foto, File::get("$trabalho/$foto"));
            }
            $fotos->delete(array_diff($fotos->files('fotos'), $daCopia));
        } finally {
            File::deleteDirectory($trabalho);
        }
    }

    /** O que o painel precisa dizer sobre a cópia, ou null se está em dia. */
    public static function aviso(): ?string
    {
        $estado = self::estado();
        if ($estado['falha'] ?? null) {
            return 'A última cópia de segurança falhou. '.$estado['falha'];
        }
        if (! ($estado['ok'] ?? null)) {
            return 'Nenhuma cópia de segurança foi feita ainda. Confira a tarefa diária na hospedagem.';
        }
        $ultima = Carbon::parse($estado['ok']);

        return $ultima->lt(now()->subHours(36))
            ? 'A cópia de segurança está atrasada. A última é de '.$ultima->format('d/m/Y, H:i').'. Confira a tarefa diária na hospedagem.'
            : null;
    }

    private static function enviar(string $arquivo): void
    {
        $destino = config('copia.destino');
        self::exigir((bool) $destino, 'A cópia foi feita, mas falta escolher onde guardá-la fora da hospedagem (COPIA_DESTINO no .env).');

        $disco = Storage::disk($destino);
        $nome = basename($arquivo);
        $leitura = fopen($arquivo, 'r');
        try {
            self::exigir($disco->writeStream($nome, $leitura) !== false, 'O destino não aceitou a cópia.');
        } finally {
            if (is_resource($leitura)) {
                fclose($leitura);
            }
        }
        self::exigir($disco->size($nome) === filesize($arquivo), 'A cópia chegou incompleta ao destino.');

        $limite = 'estrada-'.now()->subDays(config('copia.manter_dias'))->format('Y-m-d-His').'.zip';
        $vencidas = array_filter($disco->files(), fn (string $f) => preg_match('/^estrada-[\d-]{17}\.zip$/', $f) && $f < $limite);
        if ($vencidas) {
            $disco->delete($vencidas);
        }
    }

    private static function avisar(Throwable $erro): void
    {
        report($erro);
        $motivo = $erro instanceof RuntimeException && $erro::class === RuntimeException::class
            ? $erro->getMessage()
            : 'O destino ou o banco não respondeu. O detalhe está no registro de erros.';
        self::anotar(['falha' => $motivo] + self::estado());

        try {
            if ($para = config('copia.aviso')) {
                Mail::raw('A cópia de segurança do site falhou em '.now()->format('d/m/Y, H:i').".\n\n$motivo\n\nO conteúdo do site não mudou. Entre no painel para ver se o aviso continua.",
                    fn ($m) => $m->to($para)->subject('Estrada para o Céu: a cópia de segurança falhou'));
            }
        } catch (Throwable $semEmail) {
            // O painel mostra o aviso mesmo se o e-mail não sair.
            report($semEmail);
        }
    }

    private static function exportarBanco(string $destino): void
    {
        $pdo = DB::connection()->getPdo();
        $sql = fopen($destino, 'w');
        $gravar = fn (string $linha) => self::exigir(fwrite($sql, $linha) === strlen($linha), 'Faltou espaço em disco para a cópia.');

        // Datas em UTC, para valerem em qualquer servidor.
        $fuso = DB::scalar('SELECT @@session.time_zone');
        DB::statement("SET time_zone = '+00:00'");
        // Uma foto só do banco, mesmo que alguém publique durante a cópia.
        DB::unprepared('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        DB::unprepared('START TRANSACTION WITH CONSISTENT SNAPSHOT');
        try {
            $gravar("SET NAMES utf8mb4;\nSET time_zone='+00:00';\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n");
            foreach (DB::select("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'") as $linha) {
                $tabela = array_values((array) $linha)[0];
                $gravar("\nDROP TABLE IF EXISTS `$tabela`;\n".DB::selectOne("SHOW CREATE TABLE `$tabela`")->{'Create Table'}.";\n");
                if (in_array($tabela, self::SEM_DADOS, true)) {
                    continue;
                }
                foreach (DB::table($tabela)->cursor() as $registro) {
                    $campos = (array) $registro;
                    // quote() troca as quebras de linha por \n: cada INSERT ocupa uma linha só.
                    $valores = array_map(fn ($v) => $v === null ? 'NULL' : (is_int($v) || is_float($v) ? (string) $v : $pdo->quote((string) $v)), $campos);
                    $gravar("INSERT INTO `$tabela` (`".implode('`,`', array_keys($campos)).'`) VALUES ('.implode(',', $valores).");\n");
                }
            }
            $gravar("\nSET FOREIGN_KEY_CHECKS=1;\n-- fim da copia\n");
        } finally {
            DB::unprepared('COMMIT');
            DB::statement('SET time_zone = ?', [$fuso]);
            fclose($sql);
        }
    }

    private static function importarBanco(string $origem): void
    {
        $linhas = fopen($origem, 'r');
        $comando = '';
        try {
            while (($linha = fgets($linhas)) !== false) {
                if ($comando === '' && (trim($linha) === '' || str_starts_with($linha, '--'))) {
                    continue;
                }
                $comando .= $linha;
                if (str_ends_with($linha, ";\n")) {
                    DB::unprepared($comando);
                    $comando = '';
                }
            }
        } finally {
            fclose($linhas);
            DB::unprepared('SET FOREIGN_KEY_CHECKS=1');
            DB::purge();
        }
    }

    /** Só aceita um .zip íntegro, com o banco inteiro e nada além das fotos. */
    private static function conferir(string $arquivo): void
    {
        $zip = new ZipArchive;
        self::exigir(is_file($arquivo) && $zip->open($arquivo, ZipArchive::RDONLY | ZipArchive::CHECKCONS) === true, 'O arquivo da cópia não existe ou está estragado.');
        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $nome = $zip->getNameIndex($i);
                self::exigir($nome === 'banco.sql' || preg_match('~^fotos/[\w-]+\.webp$~', $nome) === 1, 'O arquivo não é uma cópia deste site.');
                $conteudo = $zip->getStream($nome);
                $fim = '';
                while ($conteudo && ! feof($conteudo)) {
                    $lido = fread($conteudo, 1 << 20);
                    self::exigir($lido !== false, 'O arquivo da cópia está estragado.');
                    $fim = substr($fim.$lido, -40);
                }
                self::exigir($nome !== 'banco.sql' || str_ends_with($fim, "-- fim da copia\n"), 'O banco desta cópia está incompleto.');
            }
            self::exigir($zip->locateName('banco.sql') !== false, 'O arquivo não é uma cópia deste site.');
        } finally {
            $zip->close();
        }
    }

    /** @return array{ok?: ?string, falha?: ?string} */
    private static function estado(): array
    {
        $arquivo = config('copia.pasta').'/estado.json';

        return is_file($arquivo) ? (json_decode((string) file_get_contents($arquivo), true) ?: []) : [];
    }

    private static function anotar(array $estado): void
    {
        File::ensureDirectoryExists(config('copia.pasta'), 0700);
        file_put_contents(config('copia.pasta').'/estado.json', json_encode($estado, JSON_UNESCAPED_UNICODE));
    }

    private static function exigir(bool $certo, string $senao): void
    {
        if (! $certo) {
            throw new RuntimeException($senao);
        }
    }
}
