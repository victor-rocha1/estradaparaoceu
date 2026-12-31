<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Os textos são guardados sem HTML, com parágrafos separados por linha em branco. */
class Texto
{
    public static function limpar(?string $texto): ?string
    {
        if ($texto === null) {
            return null;
        }
        $texto = str_replace(["\r\n", "\r"], "\n", $texto);
        // Só o que parece tag sai: strip_tags apagaria o resto da linha depois de um "<" solto.
        do {
            $texto = preg_replace('~<!--.*?-->|</?[a-z][^>]*>~is', '', $texto, -1, $tirou);
        } while ($tirou);
        $texto = preg_replace(["/[ \t]+$/m", "/\n{3,}/"], ['', "\n\n"], $texto);

        return trim($texto) === '' ? null : trim($texto);
    }

    /** @return list<string> */
    public static function paragrafos(?string $texto): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', str_replace("\r\n", "\n", (string) $texto)))));
    }

    /** Uma linha só, para a descrição da página nos buscadores e ao compartilhar. */
    public static function resumir(?string $texto, int $letras = 155): string
    {
        return Str::limit(Str::squish((string) $texto), $letras, '…', preserveWords: true);
    }
}
