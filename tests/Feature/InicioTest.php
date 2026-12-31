<?php

namespace Tests\Feature;

use App\Enums\Estado;
use App\Models\InicioCartao;
use App\Models\InicioDestaque;
use Database\Seeders\EstruturaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU02: o Início. */
class InicioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EstruturaSeeder::class);
    }

    public function test_os_cartoes_levam_as_sete_secoes_mesmo_sem_nada_publicado(): void
    {
        $pagina = $this->get('/')->assertOk();
        preg_match('~<div class="pilares">.*?</section>~s', $pagina->getContent(), $m);

        foreach (['biblia', 'jesus', 'maria', 'santos', 'oracoes', 'missa', 'reflexoes'] as $destino) {
            $this->assertStringContainsString('href="'.url($destino).'"', $m[0]);
        }
    }

    public function test_sem_estudo_publicado_nao_ha_destaque_vazio(): void
    {
        $this->capitulo(14, Estado::Rascunho);

        $this->get('/')->assertOk()->assertDontSee('Último estudo adicionado')->assertDontSee('Ler o capítulo');
    }

    public function test_o_destaque_e_o_capitulo_publicado_mais_recente(): void
    {
        $this->travelTo('2027-01-02');
        $this->capitulo(14);
        $this->travelTo('2027-01-01');
        $this->capitulo(3);

        $this->get('/')->assertSee('Último estudo adicionado')->assertSee('Tobias 14: Título do capítulo 14')->assertSee('Resumo do capítulo 14')->assertSee('href="'.url('/biblia/tobias/14').'"', false)->assertDontSee('Tobias 3');
    }

    public function test_o_destaque_escolhido_vale_ate_sair_do_ar(): void
    {
        $this->travelTo('2027-01-01');
        $escolhido = $this->capitulo(3);
        $this->travelTo('2027-01-02');
        $this->capitulo(14);
        InicioDestaque::query()->update(['capitulo_id' => $escolhido->id]);
        $this->get('/')->assertSee('Tobias 3:');

        $escolhido->guardar(Estado::Rascunho);
        $this->get('/')->assertSee('Tobias 14:')->assertDontSee('Tobias 3:');
    }

    public function test_texto_de_cartao_que_falta_aparece_marcado_so_fora_da_producao(): void
    {
        $this->get('/')->assertSee('Texto pendente: cartão Maria');
        InicioCartao::where('destino', 'maria')->update(['texto' => 'Texto do Victor']);
        $this->get('/')->assertSee('Texto do Victor')->assertDontSee('Texto pendente: cartão Maria');

        $this->app['env'] = 'production';
        $this->get('https://localhost/')->assertOk()->assertDontSee('Texto pendente');
    }

    public function test_os_cartoes_seguem_a_ordem_do_painel_com_a_biblia_primeiro(): void
    {
        InicioCartao::where('destino', 'missa')->update(['ordem' => 0]);

        $this->get('/')->assertSeeInOrder(['<h3>Bíblia</h3>', '<h3>Missa</h3>', '<h3>Jesus</h3>', '<h3>Reflexões</h3>'], false);
    }
}
