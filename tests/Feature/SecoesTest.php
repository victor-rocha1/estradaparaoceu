<?php

namespace Tests\Feature;

use App\Enums\Estado;
use App\Models\Foto;
use App\Models\Marca;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HU03: ler o conteúdo das seções. */
class SecoesTest extends TestCase
{
    use RefreshDatabase;

    private const SECOES = [
        'jesus' => ['quem', 'infancia', 'eusou', 'parabolas'], 'maria' => ['dogmas', 'escritura', 'titulos'], 'santos' => ['santos', 'apostolos'],
        'oracoes' => ['essenciais', 'marianas', 'dia'], 'missa' => ['ritos-iniciais', 'palavra', 'cores', 'simbolos'], 'reflexoes' => ['reflexoes'],
    ];

    private function estrutura(): void
    {
        foreach (self::SECOES as $categoria => $secoes) {
            foreach ($secoes as $slug) {
                $this->secao($categoria, $slug);
            }
        }
        $this->secao('jesus', 'infancia')->misterios()->create(['nome' => 'Mistérios gozosos', 'dias' => 'seg,sab']);
    }

    #[DataProvider('categorias')]
    public function test_sem_nada_publicado_mostra_em_breve_sem_filtro(string $categoria): void
    {
        $this->estrutura();
        $this->conteudo($categoria, self::SECOES[$categoria][0], 'Escondido', Estado::Revisao);

        $this->get("/$categoria")->assertOk()->assertSee('Em breve')->assertDontSee('Escondido')->assertDontSee('data-filtro', false)->assertDontSee('data-busca', false);
        $this->get("/$categoria/escondido")->assertNotFound();
    }

    public static function categorias(): array
    {
        return array_map(fn ($c) => [$c], array_combine(array_keys(self::SECOES), array_keys(self::SECOES)));
    }

    public function test_grupo_vazio_nao_ganha_filtro_e_o_resto_aparece(): void
    {
        $this->estrutura();
        $this->conteudo('jesus', 'quem', 'Verdadeiro Deus');
        $this->conteudo('jesus', 'parabolas', 'O semeador');

        $this->get('/jesus')->assertSee('Verdadeiro Deus')->assertSee('data-filtro="quem"', false)->assertDontSee('data-filtro="eusou"', false)->assertSee('Em breve');
    }

    public function test_vida_de_jesus_mostra_etapa_referencia_fruto_e_dias_do_terco(): void
    {
        $this->estrutura();
        $item = $this->conteudo('jesus', 'infancia', 'A Anunciação', mais: ['referencia' => 'Lucas 1,26-38', 'chamada' => 'Chamada']);
        $item->acontecimento()->create(['misterio' => 1, 'fruto' => 'humildade']);

        $this->get('/jesus')->assertSee('Infancia')->assertSee('Mistérios gozosos')->assertSee('segunda e sábado')->assertSee('1º mistério')->assertSee('href="'.url('/jesus/a-anunciacao').'"', false);
        $this->get('/jesus/a-anunciacao')->assertOk()->assertSee('1º mistério gozoso')->assertSee('Lucas 1,26-38. Fruto: humildade')->assertSee('Texto de A Anunciação');
    }

    public function test_anterior_e_proximo_so_passam_pelo_que_esta_publicado(): void
    {
        $this->estrutura();
        foreach (['Um' => Estado::Publicado, 'Dois' => Estado::Rascunho, 'Tres' => Estado::Publicado] as $titulo => $estado) {
            $this->conteudo('maria', 'escritura', $titulo, $estado, ['ordem' => 1]);
        }

        $this->get('/maria/um')->assertSee('1 de 2')->assertSee('href="'.url('/maria/tres').'"', false)->assertDontSee('/maria/dois');
        $this->conteudo('maria', 'dogmas', 'Dogma');
        $this->get('/maria/dogma')->assertDontSee('Próximo');
    }

    public function test_santo_mostra_festa_epoca_frase_vida_e_exemplo(): void
    {
        $this->estrutura();
        $santo = $this->conteudo('santos', 'santos', 'São Carlo Acutis', mais: ['citacao' => 'Frase do santo', 'aplicacao' => 'Exemplo de vida']);
        $santo->santo()->create(['festa' => '12 de outubro', 'epoca' => '1991–2006']);
        $santo->marcas()->attach([Marca::create(['slug' => 'jovens', 'nome' => 'Jovens', 'ordem' => 1])->id, Marca::create(['slug' => 'eucaristia', 'nome' => 'Eucaristia', 'ordem' => 2])->id]);
        Marca::create(['slug' => 'martires', 'nome' => 'Mártires']);
        $this->conteudo('santos', 'santos', 'Santa Teresinha')->marcas()->attach($santo->marcas()->pluck('marcas.id'));

        $this->get('/santos')->assertSee('12 de outubro')->assertSee('data-marcas="jovens eucaristia"', false)->assertSee('data-filtro="jovens"', false)->assertDontSee('Mártires')->assertSee('data-busca', false)->assertDontSee('<img', false);
        $this->get('/santos/sao-carlo-acutis')->assertSeeInOrder(['12 de outubro', 'São Carlo Acutis', '1991–2006', 'Frase do santo', 'Texto de São Carlo Acutis', 'Exemplo de vida']);
    }

    public function test_foto_so_aparece_com_o_credito(): void
    {
        $this->estrutura();
        $foto = Foto::create(['arquivo' => 'fotos/a.webp', 'descricao' => 'Retrato de Teresinha', 'credito' => 'Céline Martin. Domínio público.']);
        $santo = $this->conteudo('santos', 'santos', 'Santa Teresinha', mais: ['foto_id' => $foto->id]);
        $santo->santo()->create(['festa' => '1º de outubro']);

        foreach (['/santos', '/santos/santa-teresinha'] as $endereco) {
            $this->get($endereco)->assertSee('alt="Retrato de Teresinha"', false)->assertSee('Céline Martin. Domínio público.');
        }
    }

    public function test_oracoes_agrupadas_dizem_quando_rezar(): void
    {
        $this->estrutura();
        $this->conteudo('oracoes', 'essenciais', 'Pai-Nosso', mais: ['referencia' => 'A oração do Senhor', 'aplicacao' => 'Sentido']);

        $this->get('/oracoes')->assertSee('Essenciais')->assertSee('Pai-Nosso')->assertSee('A oração do Senhor');
        $this->get('/oracoes/pai-nosso')->assertSee('A oração do Senhor')->assertSee('Entenda a oração');
    }

    public function test_missa_tem_partes_momentos_em_ordem_e_falas(): void
    {
        $this->estrutura();
        foreach ([['ritos-iniciais', 'Procissão', 1], ['palavra', 'Primeira leitura', 2]] as [$secao, $titulo, $ordem]) {
            $this->conteudo('missa', $secao, $titulo, mais: ['ordem' => $ordem, 'aplicacao' => "Significado de $titulo"])->momento()->create(['posicao' => 'De pé', 'sacerdote' => 'Palavra do Senhor.', 'povo' => 'Graças a Deus.']);
        }
        $this->conteudo('missa', 'cores', 'Verde', mais: ['icone' => 'verde']);

        $this->get('/missa')->assertSeeInOrder(['Ritos Iniciais', 'Procissão', 'O que acontece', 'O que significa', 'Significado de Procissão', 'Palavra do Senhor.', 'Graças a Deus.', 'Primeira leitura', 'Verde'])
            // Pedido do Victor: a posição do corpo não aparece.
            ->assertDontSee('De pé');
        $this->get('/missa/verde')->assertOk();
        $this->get('/missa/primeira-leitura')->assertRedirect(url('/missa').'#primeira-leitura');
    }

    public function test_marca_de_um_santo_so_nao_vira_filtro(): void
    {
        $this->estrutura();
        [$martires, $fundadores] = [Marca::create(['nome' => 'Mártires', 'slug' => 'martires', 'ordem' => 1]), Marca::create(['nome' => 'Fundadores', 'slug' => 'fundadores', 'ordem' => 2])];
        $jovens = Marca::create(['nome' => 'Jovens', 'slug' => 'jovens', 'ordem' => 3]);
        $this->conteudo('santos', 'santos', 'Santa Inês')->marcas()->attach([$martires->id, $jovens->id]);
        $this->conteudo('santos', 'santos', 'São Tarcísio')->marcas()->attach([$martires->id, $jovens->id]);
        $this->conteudo('santos', 'santos', 'São Francisco')->marcas()->attach($fundadores);

        $this->get('/santos')->assertSee('data-filtro="martires"', false)->assertDontSee('data-filtro="fundadores"', false)->assertSee('Fundadores');
    }

    public function test_cores_liturgicas_ficam_em_uma_linha_so_delas(): void
    {
        $this->estrutura();
        $this->conteudo('missa', 'cores', 'Verde', mais: ['icone' => 'verde']);
        $this->conteudo('missa', 'simbolos', 'O Círio Pascal', mais: ['icone' => 'vela']);

        $this->get('/missa')->assertSeeInOrder(['--col:4', 'Verde', '--col:5', 'O Círio Pascal'], false);
    }

    public function test_reflexoes_mostram_titulo_categoria_e_chamada_sem_data(): void
    {
        $this->estrutura();
        $this->travelTo('2027-03-15');
        $this->conteudo('reflexoes', 'reflexoes', 'A Providência', mais: ['rotulo' => 'Dia a Dia', 'chamada' => 'A chamada']);
        $this->conteudo('reflexoes', 'reflexoes', 'Outra', mais: ['rotulo' => 'Oração']);

        foreach (['/reflexoes', '/reflexoes/a-providencia'] as $endereco) {
            $this->get($endereco)->assertSee('A Providência')->assertSee('Dia a Dia')->assertDontSee('2027')->assertDontSee('minutos')->assertDontSee('março');
        }
        $this->get('/reflexoes')->assertSee('A chamada')->assertSee('data-filtro="dia-a-dia"', false);
    }

    public function test_texto_do_banco_sai_escapado(): void
    {
        $this->estrutura();
        $this->conteudo('reflexoes', 'reflexoes', 'Teste', mais: ['titulo' => '<img src=x onerror=alert(1)>', 'slug' => 'teste', 'texto' => '<script>alert(1)</script>', 'rotulo' => '"><b>']);

        foreach (['/reflexoes', '/reflexoes/teste'] as $endereco) {
            $this->get($endereco)->assertDontSee('<img src=x', false)->assertDontSee('<script>alert', false)->assertDontSee('"><b>', false);
        }
    }
}
