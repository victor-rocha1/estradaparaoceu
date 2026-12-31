<?php

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\URL;

/** A imagem que aparece quando o link é colado no WhatsApp ou no Instagram: o título da página sobre o fundo do site. */
class ImagemDeCompartilhar
{
    private const LARGURA = 640;

    private const ALTURA = 340;

    /** O endereço vai assinado, para ninguém gerar imagem do site com outro texto. */
    public static function url(string $titulo, ?string $secao = null): string
    {
        return url(URL::signedRoute('compartilhar', array_filter(compact('titulo', 'secao')), absolute: false));
    }

    public static function desenhar(string $titulo, ?string $secao = null): string
    {
        $imagem = imagecreatefromjpeg(resource_path('imagens/compartilhar.jpg'));
        $vinho = imagecolorallocate($imagem, 0x7F, 0x1D, 0x1D);
        $ouro = imagecolorallocate($imagem, 0x7A, 0x5A, 0x10);

        for ($corpo = 50; $corpo > 26; $corpo -= 4) {
            $linhas = self::quebrar($titulo, $corpo);
            if (count($linhas) * $corpo * 1.65 <= self::ALTURA) {
                break;
            }
        }
        $passo = (int) ($corpo * 1.65);
        $cabem = max(1, intdiv(self::ALTURA, $passo));
        if (count($linhas) > $cabem) {
            $linhas = array_slice($linhas, 0, $cabem);
            $linhas[$cabem - 1] = mb_substr($linhas[$cabem - 1], 0, -1).'…';
        }

        $y = (int) ((544 - count($linhas) * $passo) / 2) + $corpo + ($secao ? 24 : 0);
        if ($secao) {
            self::escrever($imagem, 24, $y - $corpo - 34, $ouro, $secao);
        }
        foreach ($linhas as $i => $linha) {
            self::escrever($imagem, $corpo, $y + $i * $passo, $vinho, $linha);
        }

        ob_start();
        imagejpeg($imagem, null, 84);

        return (string) ob_get_clean();
    }

    /** @return list<string> */
    private static function quebrar(string $texto, int $corpo): array
    {
        $linhas = [''];
        foreach (preg_split('/\s+/u', trim($texto)) as $palavra) {
            $ultima = array_key_last($linhas);
            $junto = trim($linhas[$ultima].' '.$palavra);
            if (self::largura($junto, $corpo) <= self::LARGURA) {
                $linhas[$ultima] = $junto;

                continue;
            }
            // Palavra maior que a linha: corta onde couber.
            while (self::largura($palavra, $corpo) > self::LARGURA) {
                $corte = mb_strlen($palavra);
                while (self::largura(mb_substr($palavra, 0, $corte), $corpo) > self::LARGURA) {
                    $corte--;
                }
                $linhas[] = mb_substr($palavra, 0, $corte);
                $palavra = mb_substr($palavra, $corte);
            }
            $linhas[] = $palavra;
        }

        return array_values(array_filter($linhas, fn (string $linha) => $linha !== ''));
    }

    private static function largura(string $texto, int $corpo): int
    {
        $caixa = imagettfbbox($corpo, 0, self::fonte(), $texto);

        return $caixa[2] - $caixa[0];
    }

    private static function escrever(GdImage $imagem, int $corpo, int $y, int $cor, string $texto): void
    {
        imagettftext($imagem, $corpo, 0, 72, $y, $cor, self::fonte(), $texto);
    }

    private static function fonte(): string
    {
        return resource_path('fontes/lora-700.ttf');
    }
}
