<?php

namespace Tests\Visual;

use App\Models\Capitulo;
use App\Models\Conteudo;
use App\Models\Foto;
use App\Models\InicioCartao;
use App\Models\Livro;
use App\Models\Marca;
use App\Models\Secao;
use App\Models\Terco;
use App\Models\User;
use Database\Seeders\EstruturaSeeder;
use Database\Seeders\TextosEmRevisaoSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Todo o conteúdo do protótipo publicado, só para comparar as telas lado a lado.
 * Nunca no banco de trabalho nem no servidor: o Victor aprovou só Jesus, Maria e Missa, e em revisão.
 * Uso: DB_DATABASE=estrada_visual php artisan migrate:fresh --seeder="Tests\Visual\PrototipoSeeder"
 */
class PrototipoSeeder extends Seeder
{
    private const POSICOES = ['teresinha' => '50% 20%', 'agostinho' => '72% 14%', 'tomas' => '38% 30%', 'tarcisio' => '20% 20%', 'ines' => '50% 28%', 'inacio' => '55% 48%', 'francisco' => '50% 0%', 'rafael' => '20% 4%'];

    private const CARTOES = [
        'biblia' => 'Meus estudos pessoais dos livros da Bíblia.', 'jesus' => 'Quem Ele é, sua vida nos Evangelhos e o que ele representa.', 'maria' => 'Dogmas, passagens bíblicas, títulos.',
        'santos' => 'A história de quem trilhou essa estrada antes de nós.', 'oracoes' => 'Diversas orações do dia a dia e terço explicados.',
        'missa' => 'Missa passo a passo, ritos, cores litúrgicas, símbolos e tradições da Igreja.', 'reflexoes' => 'Notas sobre a Escritura, o Catecismo, a oração e o dia a dia.',
    ];

    public function run(): void
    {
        if (DB::getDatabaseName() !== 'estrada_visual') {
            throw new RuntimeException('Este preenchimento só roda no banco estrada_visual.');
        }

        $this->call([EstruturaSeeder::class, TextosEmRevisaoSeeder::class]);
        (new User)->forceFill(['name' => 'Victor', 'email' => 'visual@exemplo.com', 'papel' => 'admin', 'ativo' => true])->save();
        $dados = json_decode(file_get_contents(__DIR__.'/prototipo.json'), true);

        foreach (self::CARTOES as $destino => $texto) {
            InicioCartao::where('destino', $destino)->update(compact('texto'));
        }
        foreach ($dados['textoSecoes'] as $slug => $texto) {
            Secao::where('categoria', 'oracoes')->where('slug', $slug)->update(compact('texto'));
        }
        Secao::where('slug', 'apostolos')->update(['texto' => 'Os Doze, enviados por Jesus, e São Paulo, apóstolo dos gentios. O desenho mostra o símbolo com que a tradição representa cada um.']);

        foreach (['santos', 'oracoes', 'reflexoes'] as $categoria) {
            foreach ($dados[$categoria] as $i => $item) {
                $conteudo = new Conteudo(Arr::only($item, (new Conteudo)->getFillable()) + ['ordem' => $i + 1]);
                $conteudo->secao_id = Secao::where('categoria', $categoria)->where('slug', $item['secao'])->value('id');
                $conteudo->foto_id = $this->foto($item);
                $conteudo->save();
                if ($categoria === 'santos') {
                    $conteudo->santo()->create(Arr::only($item, ['festa', 'epoca']));
                    $conteudo->marcas()->sync(Marca::whereIn('nome', explode('|', $item['marcas'] ?? ''))->pluck('id'));
                }
            }
        }
        Conteudo::all()->each->publicar('Comparação visual');

        foreach ($dados['tercos'] as $item) {
            $terco = Terco::firstWhere('slug', $item['slug']);
            $terco->fill(Arr::only($item, $terco->getFillable()))->publicar('Comparação visual');
            foreach (['passos', 'meditacoes'] as $partes) {
                foreach ($item[$partes] ?? [] as $i => $parte) {
                    $terco->{$partes}()->create($parte + ['ordem' => $i + 1]);
                }
            }
            foreach ($item['oracoes'] as $i => $slug) {
                $terco->oracoes()->attach(Conteudo::where('categoria', 'oracoes')->where('slug', $slug)->value('id'), ['ordem' => $i + 1]);
            }
        }

        $tobias = Livro::firstWhere('slug', 'tobias');
        $tobias->fill(['resumo' => $dados['tobias']['resumo']])->publicar('Comparação visual');
        $t = $dados['tobias']['t14'];
        foreach ($dados['tobias']['caps'] as $i => $titulo) {
            $capitulo = new Capitulo(['livro_id' => $tobias->id, 'numero' => $i + 1, 'titulo' => $titulo, 'resumo' => $i === 13 ? $t[0] : null]);
            $capitulo->publicar('Comparação visual');
            if ($i === 13) {
                $capitulo->passagens()->create(['ordem' => 1, 'versiculos' => '1-11', 'titulo' => 'As Últimas Palavras de Tobit e o Testamento de Fé', 'resumo' => $t[1], 'explicacao' => $t[2], 'catecismo' => $t[3], 'complemento' => $t[4]]);
                $capitulo->passagens()->create(['ordem' => 2, 'versiculos' => '12-15', 'titulo' => 'A Obediência de Tobias e o Cumprimento das Promessas', 'resumo' => $t[5], 'explicacao' => $t[6], 'catecismo' => $t[7], 'complemento' => $t[8]]);
            }
        }
    }

    /** @param array<string, mixed> $item */
    private function foto(array $item): ?int
    {
        $origem = base_path("prototipo/src/img/{$item['slug']}.webp");
        if (! isset(self::POSICOES[$item['slug']]) || ! is_file($origem)) {
            return null;
        }
        Storage::disk('public')->put($arquivo = "fotos/visual-{$item['slug']}.webp", file_get_contents($origem));

        return Foto::create(['arquivo' => $arquivo, 'descricao' => $item['titulo'], 'credito' => $item['credito'], 'posicao' => self::POSICOES[$item['slug']]])->id;
    }
}
