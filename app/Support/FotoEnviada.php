<?php

namespace App\Support;

use GdImage;
use Throwable;

/** Transforma a foto enviada em um WebP leve. Redesenhar também tira os dados do aparelho e do lugar em que ela foi feita. */
class FotoEnviada
{
    public const PESO_MAXIMO_KB = 8192;

    /** Acima disso o servidor pode não ter memória para abrir a foto. */
    private const PONTOS_MAXIMOS = 30_000_000;

    private const MAIOR_LADO = 1200;

    public static function cabe(string $arquivo): bool
    {
        [$largura, $altura] = @getimagesize($arquivo) ?: [0, 0];

        return $largura * $altura <= self::PONTOS_MAXIMOS;
    }

    /** O WebP pronto, ou null se o arquivo não abre como foto. */
    public static function converter(string $arquivo): ?string
    {
        try {
            $original = @imagecreatefromstring((string) file_get_contents($arquivo));
            if (! $original) {
                return null;
            }
            $escala = min(1, self::MAIOR_LADO / max(imagesx($original), imagesy($original)));
            $foto = imagecreatetruecolor(max(1, (int) round(imagesx($original) * $escala)), max(1, (int) round(imagesy($original) * $escala)));
            imagefill($foto, 0, 0, imagecolorallocate($foto, 255, 255, 255)); // fundo de PNG transparente
            imagecopyresampled($foto, $original, 0, 0, 0, 0, imagesx($foto), imagesy($foto), imagesx($original), imagesy($original));
            unset($original);
            $foto = self::endireitar($foto, $arquivo);

            ob_start();
            imagewebp($foto, null, 82);

            return ob_get_clean() ?: null;
        } catch (Throwable $erro) {
            report($erro);

            return null;
        }
    }

    /** O celular grava a foto deitada e anota no arquivo como ela deve ser girada. */
    private static function endireitar(GdImage $foto, string $arquivo): GdImage
    {
        $marca = @exif_imagetype($arquivo) === IMAGETYPE_JPEG ? (@exif_read_data($arquivo)['Orientation'] ?? 1) : 1;
        if (in_array($marca, [2, 4, 5, 7], true)) {
            imageflip($foto, $marca === 4 ? IMG_FLIP_VERTICAL : IMG_FLIP_HORIZONTAL);
        }
        $graus = [3 => 180, 5 => 90, 6 => -90, 7 => -90, 8 => 90][$marca] ?? 0;

        return $graus ? imagerotate($foto, $graus, 0) : $foto;
    }
}
