<?php

namespace Tests\Feature;

use App\Enums\Estado;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU05: o que está pendente e o que está no ar. A entrada está em AcessoTest. */
class VisaoGeralTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->admin());
    }

    public function test_mostra_rascunhos_e_itens_em_revisao_com_link_para_editar(): void
    {
        $capitulo = $this->capitulo(3, Estado::Rascunho);
        $jesus = $this->conteudo('jesus', 'quem', 'Verdadeiro Deus', Estado::Revisao);

        $this->get('/admin')->assertOk()
            ->assertSee('Olá, Victor')
            ->assertSeeInOrder(['Para terminar', 'Tobias 3', 'Rascunho', 'Verdadeiro Deus', 'Em revisão'])
            ->assertSee('href="'.$capitulo->urlNoPainel().'"', false)
            ->assertSee('href="'.$jesus->urlNoPainel().'"', false);
    }

    public function test_mostra_as_ultimas_publicacoes_da_mais_nova_para_a_mais_antiga(): void
    {
        $this->travelTo('2027-01-01');
        $this->capitulo(1);
        $this->travelTo('2027-01-02');
        $this->conteudo('reflexoes', 'reflexoes', 'Reflexão nova');

        $this->get('/admin')->assertSeeInOrder(['No ar', 'Reflexão nova', 'Tobias 1']);
    }

    public function test_muitos_pendentes_viram_um_link_para_a_lista(): void
    {
        foreach (range(1, 5) as $i) {
            $this->conteudo('maria', 'dogmas', "Pendente $i", Estado::Revisao);
        }

        $this->get('/admin')->assertSee('Pendente 3')->assertDontSee('Pendente 4')->assertSee('Ver os 5 de Maria');
    }

    public function test_sem_nada_a_pagina_continua_apresentavel(): void
    {
        $this->get('/admin')->assertOk()->assertSee('Nada pendente')->assertSee('Nada publicado ainda');
    }

    public function test_o_menu_tem_todas_as_categorias_e_ver_o_site(): void
    {
        $pagina = $this->get('/admin');
        foreach (['biblia', 'jesus', 'maria', 'santos', 'oracoes', 'tercos', 'missa', 'reflexoes', 'inicio', 'fotos'] as $caminho) {
            $pagina->assertSee('href="'.url("admin/$caminho").'"', false);
        }
        $pagina->assertSee('Ver o site')->assertSee('Sair');
    }

    public function test_livros_e_tercos_ainda_vazios_nao_enchem_a_lista(): void
    {
        $this->livro('Jonas');
        $this->terco('misericordia', 'Terço da Divina Misericórdia', Estado::Rascunho);

        $this->get('/admin')->assertDontSee('Jonas')->assertDontSee('Terço da Divina Misericórdia');
    }
}
