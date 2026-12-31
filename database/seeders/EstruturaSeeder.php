<?php

namespace Database\Seeders;

use App\Models\InicioCartao;
use App\Models\InicioDestaque;
use App\Models\Livro;
use App\Models\Marca;
use App\Models\Secao;
use App\Models\Terco;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Nomes dos livros, grupos de cada categoria, filtros, terços e cartões do Início. Nenhum texto de estudo. */
class EstruturaSeeder extends Seeder
{
    private const LIVROS = [
        'AT' => [
            'Gênesis', 'Êxodo', 'Levítico', 'Números', 'Deuteronômio', 'Josué', 'Juízes', 'Rute', '1 Samuel', '2 Samuel', '1 Reis', '2 Reis',
            '1 Crônicas', '2 Crônicas', 'Esdras', 'Neemias', 'Tobias', 'Judite', 'Ester', '1 Macabeus', '2 Macabeus', 'Jó', 'Salmos', 'Provérbios',
            'Eclesiastes', 'Cântico dos Cânticos', 'Sabedoria', 'Eclesiástico', 'Isaías', 'Jeremias', 'Lamentações', 'Baruc', 'Ezequiel', 'Daniel',
            'Oseias', 'Joel', 'Amós', 'Abdias', 'Jonas', 'Miqueias', 'Naum', 'Habacuc', 'Sofonias', 'Ageu', 'Zacarias', 'Malaquias',
        ],
        'NT' => [
            'Mateus', 'Marcos', 'Lucas', 'João', 'Atos dos Apóstolos', 'Romanos', '1 Coríntios', '2 Coríntios', 'Gálatas', 'Efésios', 'Filipenses',
            'Colossenses', '1 Tessalonicenses', '2 Tessalonicenses', '1 Timóteo', '2 Timóteo', 'Tito', 'Filemon', 'Hebreus', 'Tiago', '1 Pedro',
            '2 Pedro', '1 João', '2 João', '3 João', 'Judas', 'Apocalipse',
        ],
    ];

    /** slug => [nome, texto, referência]. Só Jesus, Maria e Missa têm texto, vindo do protótipo. */
    private const SECOES = [
        'jesus' => [
            'quem' => ['Quem é Jesus', 'O que os primeiros concílios professaram sobre Cristo. O ano indica quando cada verdade foi definida.'],
            'infancia' => ['Infância', 'Deus entra na história pela porta mais simples: um sim, uma casa, uma manjedoura.'],
            'vida-publica' => ['Vida pública', 'Do Jordão ao Cenáculo, Jesus revela quem é e anuncia que o Reino chegou.'],
            'paixao' => ['Paixão', 'Em menos de um dia, do Horto ao Calvário, Ele entrega a vida por nós.'],
            'gloria' => ['Glória', 'O túmulo está vazio. Os dois últimos mistérios mostram em Maria o que Cristo promete a todos nós.'],
            'eusou' => ['“Eu sou”', 'No Evangelho de João, Jesus se apresenta com sete imagens. Seis estão aqui, e a sétima abre esta página: o caminho, a verdade e a vida.'],
            'parabolas' => ['Parábolas', 'Histórias simples com que Jesus abre o coração do Pai.'],
        ],
        'maria' => [
            'dogmas' => ['Os quatro dogmas marianos', 'Verdades de fé que a Igreja reconheceu ao longo dos séculos. O ano indica a definição.'],
            'escritura' => ['Maria na Sagrada Escritura', 'A estrada de Maria, do anúncio do anjo ao Cenáculo. Toque em cada parada para ler a explicação.'],
            'titulos' => ['Títulos e devoções', 'Uma só Mãe, muitos nomes. A data é a da festa ou memória litúrgica.'],
        ],
        'santos' => [
            'santos' => ['Santos'],
            'apostolos' => ['Apóstolos'],
        ],
        'oracoes' => [
            'essenciais' => ['Orações essenciais'],
            'marianas' => ['Com Maria'],
            'dia' => ['Para o dia a dia'],
        ],
        'missa' => [
            'ritos-iniciais' => ['Ritos iniciais', 'De pessoas dispersas, tornamo-nos uma assembleia pronta para ouvir e celebrar.', 'IGMR 46 a 54'],
            'palavra' => ['Liturgia da Palavra', 'Quando se lê a Sagrada Escritura na Igreja, é o próprio Deus que fala ao seu povo.', 'IGMR 55 a 71'],
            'eucaristia' => ['Liturgia Eucarística', 'Fazemos o que o Senhor mandou fazer em sua memória. É o centro de toda a celebração.', 'IGMR 72 a 89 e CIC 1353 a 1355'],
            'ritos-finais' => ['Ritos finais', 'A celebração termina, e a missão começa.', 'IGMR 90'],
            'cores' => ['Cores litúrgicas'],
            'simbolos' => ['Símbolos'],
            'ritos' => ['Ritos'],
            'tradicoes' => ['Tradições'],
        ],
        'reflexoes' => [
            'reflexoes' => ['Reflexões'],
        ],
    ];

    private const MISTERIOS = [
        'infancia' => ['Mistérios gozosos', 'seg,sab'],
        'vida-publica' => ['Mistérios luminosos', 'qui'],
        'paixao' => ['Mistérios dolorosos', 'ter,sex'],
        'gloria' => ['Mistérios gloriosos', 'dom,qua'],
    ];

    private const MARCAS = ['Mártires', 'Doutores da Igreja', 'Eucaristia', 'Jovens', 'Fundadores', 'Arcanjos'];

    private const TERCOS = ['santo-terco' => 'O Santo Terço', 'misericordia' => 'Terço da Divina Misericórdia', 'sete-dores' => 'Coroa das Sete Dores'];

    /** destino => [título, ícone]. O texto vem de config/textos.php. */
    private const CARTOES = [
        'biblia' => ['Bíblia', 'livro'],
        'jesus' => ['Jesus', 'jhs'],
        'maria' => ['Maria', 'maria'],
        'santos' => ['Santos', 'santo'],
        'oracoes' => ['Orações', 'terco'],
        'missa' => ['Missa', 'calice'],
        'reflexoes' => ['Reflexões', 'pena'],
    ];

    public function run(): void
    {
        // O que o painel edita só é criado; o que vive no código (grupos, textos dos cartões) acompanha o código.
        foreach (self::LIVROS as $testamento => $nomes) {
            foreach ($nomes as $i => $nome) {
                Livro::firstOrCreate(['slug' => Str::slug($nome)], ['nome' => $nome, 'testamento' => $testamento, 'ordem' => $i + 1]);
            }
        }

        foreach (self::SECOES as $categoria => $secoes) {
            foreach (array_keys($secoes) as $i => $slug) {
                [$nome, $texto, $referencia] = $secoes[$slug] + [1 => null, 2 => null];
                $secao = Secao::updateOrCreate(compact('categoria', 'slug'), compact('nome', 'texto', 'referencia') + ['ordem' => $i + 1]);
                if ($categoria === 'jesus' && isset(self::MISTERIOS[$slug])) {
                    [$grupo, $dias] = self::MISTERIOS[$slug];
                    $secao->misterios()->updateOrCreate([], ['nome' => $grupo, 'dias' => $dias]);
                }
            }
        }

        foreach (self::MARCAS as $i => $nome) {
            Marca::updateOrCreate(['slug' => Str::slug($nome)], ['nome' => $nome, 'ordem' => $i + 1]);
        }

        foreach (array_keys(self::TERCOS) as $i => $slug) {
            Terco::firstOrCreate(compact('slug'), ['titulo' => self::TERCOS[$slug], 'ordem' => $i + 1]);
        }

        foreach (array_keys(self::CARTOES) as $i => $destino) {
            [$titulo, $icone] = self::CARTOES[$destino];
            $cartao = InicioCartao::firstOrNew(compact('destino'), ['ordem' => $i + 1]);
            $cartao->fill(compact('titulo', 'icone') + ['texto' => (string) config("textos.cartoes.$destino")])->save();
        }

        InicioDestaque::firstOrCreate(['id' => 1]);
    }
}
