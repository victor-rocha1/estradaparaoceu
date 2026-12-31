<?php

namespace Tests\Feature;

use App\Enums\Estado;
use App\Models\Conteudo;
use App\Models\InicioCartao;
use App\Models\InicioDestaque;
use App\Models\Terco;
use Database\Seeders\EstruturaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HU08: organizar ordem e destaque. As passagens mudam de ordem na ficha do capítulo (PainelCapitulosTest). */
class OrdemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EstruturaSeeder::class);
        $this->actingAs($this->admin());
    }

    #[DataProvider('listas')]
    public function test_reordena_santos_oracoes_e_reflexoes_e_o_site_acompanha(string $categoria, string $secao): void
    {
        $itens = collect(['Alfa', 'Beta', 'Gama'])->map(fn ($t, $i) => $this->conteudo($categoria, $secao, $t, mais: ['ordem' => $i + 1]));
        [$a, $b, $g] = $itens->pluck('id')->all();

        $this->get("/admin/$categoria")->assertSee('Mudar a ordem')->assertSee('aria-label="Subir Beta"', false)->assertSee('aria-label="Descer Beta"', false);
        $this->putJson('/admin/ordem/'.$itens[0]->secao_id, ['ids' => [$g, $a, $b]])->assertOk()->assertJson(['recado' => 'Ordem salva.']);

        $this->get("/$categoria")->assertSeeInOrder(['<h3>Gama</h3>', '<h3>Alfa</h3>', '<h3>Beta</h3>'], false);
        $this->get("/admin/$categoria")->assertSeeInOrder(['>Gama</a>', '>Alfa</a>', '>Beta</a>'], false);
    }

    public static function listas(): array
    {
        return [['santos', 'santos'], ['oracoes', 'essenciais'], ['reflexoes', 'reflexoes']];
    }

    public function test_ordenar_nao_muda_data_nem_publicacao_e_quem_ficou_de_fora_vai_para_o_fim(): void
    {
        $this->travelTo('2027-01-01');
        [$a, $b, $novo] = collect(['A', 'B', 'Criado em outra aba'])->map(fn ($t, $i) => $this->conteudo('santos', 'santos', $t, mais: ['ordem' => $i + 1]))->all();
        $antes = $a->fresh()->only(['updated_at', 'publicado_em', 'estado']);
        $this->travelTo('2027-02-01');

        $this->putJson('/admin/ordem/'.$a->secao_id, ['ids' => [$b->id, $a->id]])->assertOk();

        $this->assertEquals($antes, $a->fresh()->only(['updated_at', 'publicado_em', 'estado']));
        $this->assertSame([$b->id, $a->id, $novo->id], Conteudo::orderBy('ordem')->pluck('id')->all());
    }

    public function test_recusa_item_de_outra_secao_repetido_ou_lista_que_nao_existe(): void
    {
        $santo = $this->conteudo('santos', 'santos', 'Santo');
        $outro = $this->conteudo('oracoes', 'essenciais', 'Oração');

        $this->putJson("/admin/ordem/$santo->secao_id", ['ids' => [$santo->id, $outro->id]])->assertUnprocessable();
        $this->putJson("/admin/ordem/$santo->secao_id", ['ids' => [$santo->id, $santo->id]])->assertUnprocessable();
        $this->putJson("/admin/ordem/$santo->secao_id", ['ids' => 'x'])->assertUnprocessable();
        $this->putJson('/admin/ordem/999999', ['ids' => [$santo->id]])->assertNotFound();
        $this->putJson('/admin/ordem/livros', ['ids' => [1]])->assertNotFound();
    }

    public function test_reordena_tercos_e_cartoes_do_inicio_com_a_biblia_sempre_primeiro(): void
    {
        $tercos = Terco::orderByDesc('ordem')->pluck('id')->all();
        $this->putJson('/admin/ordem/tercos', ['ids' => $tercos])->assertOk();
        $this->assertSame($tercos, Terco::orderBy('ordem')->pluck('id')->all());

        $cartoes = InicioCartao::where('destino', '!=', 'biblia')->orderByDesc('ordem')->pluck('id');
        $this->get('/admin/inicio')->assertOk()->assertSee('Ordem dos cartões')->assertDontSee('Subir Bíblia');
        $this->putJson('/admin/ordem/inicio', ['ids' => $cartoes->all()])->assertOk();
        $this->get('/')->assertSeeInOrder(['<h3>Bíblia</h3>', '<h3>Reflexões</h3>', '<h3>Missa</h3>', '<h3>Jesus</h3>'], false);

        // Preencher de novo a estrutura, a cada publicação do sistema, não desfaz a escolha.
        $this->seed(EstruturaSeeder::class);
        $this->assertSame($cartoes->all(), InicioCartao::where('destino', '!=', 'biblia')->orderBy('ordem')->pluck('id')->all());
        $this->assertSame($tercos, Terco::orderBy('ordem')->pluck('id')->all());
    }

    public function test_capitulos_seguem_o_numero_e_nao_tem_como_mudar(): void
    {
        $this->capitulo(14);
        $this->capitulo(2);

        $this->get('/admin/biblia/tobias')->assertSeeInOrder(['Tobias 2', 'Tobias 14'])->assertDontSee('Mudar a ordem')->assertDontSee('data-sobe', false);
        $this->get('/biblia/tobias')->assertSeeInOrder(['Título do capítulo 2', 'Título do capítulo 14']);
    }

    public function test_destaque_fixo_ou_automatico(): void
    {
        $this->travelTo('2027-01-01');
        $antigo = $this->capitulo(3);
        $this->travelTo('2027-01-02');
        $this->capitulo(14);
        $rascunho = $this->capitulo(5, Estado::Rascunho);

        $this->get('/admin/inicio')->assertSee('Automático: o capítulo publicado mais recente')->assertSee('Tobias 3: Título do capítulo 3')->assertDontSee('Tobias 5');

        $this->putJson('/admin/inicio', ['capitulo_id' => $antigo->id])->assertOk()->assertJson(['recado' => 'Destaque salvo.']);
        $this->get('/')->assertSee('Tobias 3:')->assertDontSee('Tobias 14:');
        $this->get('/admin/inicio')->assertSee('value="'.$antigo->id.'" selected', false);

        $this->putJson('/admin/inicio', ['capitulo_id' => $rascunho->id])->assertUnprocessable();

        // Sem JavaScript, o formulário envia e volta para a tela.
        $this->put('/admin/inicio', ['capitulo_id' => ''])->assertRedirect('/admin/inicio')->assertSessionHas('recado', 'Destaque salvo.');
        $this->assertNull(InicioDestaque::sole()->capitulo_id);
        $this->get('/')->assertSee('Tobias 14:');
    }
}
