<?php

namespace App\Support;

/** O menu do site: seis itens, dois deles com gaveta. */
class Navegacao
{
    /** @return list<array{nome: string, caminho?: string, filhos?: list<array{caminho: string, nome: string, icone: string, texto: string}>}> */
    public static function menu(): array
    {
        $filho = fn (string $caminho, string $nome, string $icone, string $texto) => compact('caminho', 'nome', 'icone', 'texto');

        return [
            ['nome' => 'Início', 'caminho' => '/'],
            ['nome' => 'Bíblia', 'caminho' => 'biblia'],
            ['nome' => 'Cristo e os santos', 'filhos' => [
                $filho('jesus', 'Jesus', 'jhs', 'Sua vida, de Nazaré à glória'),
                $filho('maria', 'Maria', 'maria', 'Dogmas, passagens bíblicas e títulos'),
                $filho('santos', 'Santos', 'santo', 'Quem trilhou essa estrada antes de nós'),
                $filho('santos?f=apostolos', 'Apóstolos', 'chaves', 'Os Doze e São Paulo'),
            ]],
            ['nome' => 'Orações', 'filhos' => [
                $filho('oracoes', 'Todas as orações', 'pena', 'Do Sinal da Cruz à bênção da mesa'),
                $filho('oracoes/santo-terco', 'Santo Terço', 'terco', 'Conta por conta, com os vinte mistérios'),
                $filho('oracoes/misericordia', 'Divina Misericórdia', 'maria', 'O terço de Santa Faustina'),
                $filho('oracoes/sete-dores', 'Sete Dores', 'gota', 'A coroa de Nossa Senhora das Dores'),
            ]],
            ['nome' => 'Missa', 'caminho' => 'missa'],
            ['nome' => 'Reflexões', 'caminho' => 'reflexoes'],
        ];
    }

    /** O item do menu que corresponde à página aberta: o caminho mais longo que combina com ela. */
    public static function atual(): string
    {
        $pagina = request()->path();
        if ($pagina === 'santos' && request()->query('f') === 'apostolos') {
            return 'santos?f=apostolos';
        }
        $caminhos = collect(self::menu())->flatMap(fn ($item) => isset($item['filhos']) ? array_column($item['filhos'], 'caminho') : [$item['caminho']]);

        return $caminhos
            ->filter(fn (string $caminho) => $pagina === $caminho || str_starts_with($pagina, $caminho.'/'))
            ->sortByDesc(fn (string $caminho) => strlen($caminho))
            ->first() ?? '';
    }
}
