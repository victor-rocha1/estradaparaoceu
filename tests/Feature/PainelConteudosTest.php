<?php

namespace Tests\Feature;

use App\Enums\Categoria;
use App\Enums\Estado;
use App\Models\Conteudo;
use App\Models\Marca;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU07: as outras categorias pelo painel. */
class PainelConteudosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->admin());
    }

    private function dados(string $categoria, string $secao, array $mais = []): array
    {
        return $mais + ['acao' => 'publicar', 'secao_id' => $this->secao($categoria, $secao)->id, 'titulo' => 'Título novo', 'texto' => "Um\n\nDois", 'revisor' => 'Pe. João'];
    }

    public function test_publica_uma_reflexao_com_paragrafos_e_sem_campo_de_data(): void
    {
        $this->secao('reflexoes', 'reflexoes');
        $this->get('/admin/reflexoes/novo')->assertOk()->assertSee('Nova reflexão')->assertSee('Categoria')->assertDontSee('type="date"', false)->assertDontSee('Seção da página');

        $this->post('/admin/reflexoes', $this->dados('reflexoes', 'reflexoes', ['rotulo' => 'Oração', 'chamada' => 'Chamada curta']))->assertSessionHasNoErrors()->assertSessionHas('recado', 'Publicado.');

        $this->assertSame('titulo-novo', Conteudo::sole()->slug);
        $this->get('/reflexoes/titulo-novo')->assertOk()->assertSee('<p>Um</p>', false)->assertSee('<p>Dois</p>', false);
    }

    public function test_reflexao_exige_categoria_e_chamada_para_publicar_mas_nao_para_rascunho(): void
    {
        $dados = $this->dados('reflexoes', 'reflexoes');
        $this->post('/admin/reflexoes', $dados)->assertSessionHasErrors(['rotulo', 'chamada']);
        $this->post('/admin/reflexoes', ['acao' => 'rascunho', 'texto' => ''] + $dados)->assertSessionHasNoErrors();

        $this->assertSame(Estado::Rascunho, Conteudo::sole()->estado);
    }

    public function test_o_endereco_nao_muda_com_o_titulo_e_nunca_se_repete(): void
    {
        $dados = $this->dados('reflexoes', 'reflexoes', ['rotulo' => 'Oração', 'chamada' => 'C']);
        $this->post('/admin/reflexoes', $dados);
        $this->post('/admin/reflexoes', $dados);
        $this->assertSame(['titulo-novo', 'titulo-novo-2'], Conteudo::orderBy('id')->pluck('slug')->all());

        $this->put(Conteudo::first()->urlNoPainel(), ['titulo' => 'Outro título'] + $dados)->assertSessionHasNoErrors();
        $this->assertSame(['Outro título', 'titulo-novo'], [Conteudo::first()->titulo, Conteudo::first()->slug]);
    }

    public function test_oracao_nao_usa_o_endereco_de_um_terco(): void
    {
        $this->terco('santo-terco', 'O Santo Terço');
        $this->post('/admin/oracoes', $this->dados('oracoes', 'essenciais', ['titulo' => 'Santo Terço', 'referencia' => 'À noite']))->assertSessionHasNoErrors();

        $this->assertSame('santo-terco-2', Conteudo::sole()->slug);
    }

    public function test_oracao_tem_grupo_quando_rezar_e_texto(): void
    {
        $this->post('/admin/oracoes', $this->dados('oracoes', 'essenciais', ['texto' => '']))->assertSessionHasErrors(['texto', 'referencia']);
        $this->post('/admin/oracoes', $this->dados('oracoes', 'essenciais', ['referencia' => 'Ao acordar', 'aplicacao' => 'Entenda']))->assertSessionHasNoErrors();

        $this->get(Conteudo::sole()->urlNoPainel())->assertSee('Quando rezar')->assertSee('Ao acordar')->assertSee('Entenda a oração');
    }

    public function test_santo_tem_festa_epoca_frase_vida_e_marcas(): void
    {
        $marca = Marca::create(['slug' => 'jovens', 'nome' => 'Jovens', 'ordem' => 1]);
        $this->post('/admin/santos', $this->dados('santos', 'santos'))->assertSessionHasErrors('festa');
        $this->post('/admin/santos', $this->dados('santos', 'santos', ['festa' => '12 de outubro', 'epoca' => '1991–2006', 'citacao' => 'Frase', 'marcas' => [$marca->id]]))->assertSessionHasNoErrors();

        $santo = Conteudo::sole();
        $this->assertSame(['12 de outubro', '1991–2006', ['Jovens']], [$santo->santo->festa, $santo->santo->epoca, $santo->marcas->pluck('nome')->all()]);
        $this->get($santo->urlNoPainel())->assertSee('value="12 de outubro"', false)->assertSee('value="'.$marca->id.'" checked', false);
    }

    public function test_cada_categoria_mostra_so_os_campos_dela(): void
    {
        $so = [
            'jesus' => ['Fruto do mistério'], 'maria' => ['Seção da página'], 'santos' => ['Dia da festa'], 'oracoes' => ['Quando rezar'],
            'missa' => ['O sacerdote diz', 'Respondemos'], 'reflexoes' => [],
        ];
        $this->secao('jesus', 'infancia')->misterios()->create(['nome' => 'Mistérios gozosos', 'dias' => 'seg']);
        $this->secao('maria', 'outra');
        foreach (array_keys($so) as $categoria) {
            $this->secao($categoria, $categoria === 'jesus' ? 'infancia' : 'x');
            $pagina = $this->get("/admin/$categoria/novo")->assertOk();
            foreach ($so as $dona => $rotulos) {
                foreach ($rotulos as $rotulo) {
                    if ($rotulo === 'Seção da página' && $categoria === 'jesus') {
                        continue;
                    }
                    $dona === $categoria ? $pagina->assertSee($rotulo) : $pagina->assertDontSee($rotulo);
                }
            }
        }
    }

    public function test_acontecimento_da_vida_de_jesus_guarda_misterio_e_fruto(): void
    {
        $this->secao('jesus', 'infancia')->misterios()->create(['nome' => 'Mistérios gozosos', 'dias' => 'seg']);
        $this->post('/admin/jesus', $this->dados('jesus', 'infancia', ['referencia' => 'Lucas 1', 'chamada' => 'C', 'misterio' => '9']))->assertSessionHasErrors('misterio');
        $this->post('/admin/jesus', $this->dados('jesus', 'infancia', ['referencia' => 'Lucas 1', 'chamada' => 'C', 'misterio' => '1', 'fruto' => 'humildade']))->assertSessionHasNoErrors();

        $item = Conteudo::sole();
        $this->assertSame([1, 'humildade'], [$item->acontecimento->misterio, $item->acontecimento->fruto]);
        $this->assertSame(Categoria::Jesus, $item->categoria);
    }

    public function test_momento_da_missa_guarda_as_falas_e_nao_pede_a_posicao(): void
    {
        $this->post('/admin/missa', $this->dados('missa', 'palavra', ['sacerdote' => 'Palavra do Senhor.', 'povo' => 'Graças a Deus.']))->assertSessionHasNoErrors();

        $this->get('/admin/missa/novo')->assertDontSee('Posição do corpo');
        $momento = Conteudo::sole()->momento;
        $this->assertSame(['Palavra do Senhor.', 'Graças a Deus.'], [$momento->sacerdote, $momento->povo]);
    }

    public function test_recusa_secao_de_outra_categoria(): void
    {
        $this->post('/admin/jesus', $this->dados('maria', 'dogmas'))->assertSessionHasErrors('secao_id');
        $this->assertSame(0, Conteudo::count());
    }

    public function test_item_de_outra_categoria_nao_abre(): void
    {
        $maria = $this->conteudo('maria', 'dogmas', 'Maternidade divina');

        $this->get("/admin/jesus/$maria->id")->assertNotFound();
        $this->put("/admin/jesus/$maria->id", $this->dados('jesus', 'quem'))->assertNotFound();
        $this->get("/admin/maria/$maria->id")->assertOk();
    }

    public function test_a_previa_de_cada_categoria_abre_sem_gravar(): void
    {
        foreach (['jesus' => 'quem', 'maria' => 'dogmas', 'santos' => 'santos', 'oracoes' => 'essenciais', 'missa' => 'palavra', 'reflexoes' => 'reflexoes'] as $categoria => $secao) {
            $this->post("/admin/$categoria", ['acao' => 'ver', 'revisor' => ''] + $this->dados($categoria, $secao))->assertOk()->assertSee('Título novo')->assertSee('Dois');
        }
        $this->assertSame(0, Conteudo::count());
    }

    public function test_item_novo_vai_para_o_fim_da_secao(): void
    {
        $this->conteudo('maria', 'dogmas', 'Antigo', mais: ['ordem' => 7]);
        $this->post('/admin/maria', $this->dados('maria', 'dogmas', ['chamada' => 'C']))->assertSessionHasNoErrors();

        $this->assertSame(8, Conteudo::firstWhere('titulo', 'Título novo')->ordem);
    }

    public function test_link_do_conteudo_so_aponta_para_o_proprio_site(): void
    {
        $dados = $this->dados('jesus', 'quem', ['chamada' => 'C', 'link_texto' => 'Ver']);
        $this->post('/admin/jesus', $dados + ['link_destino' => 'javascript:alert(1)'])->assertSessionHasErrors('link_destino');
        $this->post('/admin/jesus', $dados + ['link_destino' => '//outro.com'])->assertSessionHasErrors('link_destino');
        $this->post('/admin/jesus', $dados + ['link_destino' => '/santos?f=apostolos'])->assertSessionHasNoErrors();
    }
}
