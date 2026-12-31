<?php

namespace Tests\Feature;

use App\Enums\Estado;
use App\Models\Terco;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HU04: rezar o terço passo a passo. HU07: publicar os terços pelo painel. */
class TercosTest extends TestCase
{
    use RefreshDatabase;

    private function completo(string $slug = 'santo-terco', string $titulo = 'O Santo Terço'): Terco
    {
        $terco = $this->terco($slug, $titulo, mais: ['introducao' => "Primeiro parágrafo\n\nSegundo", 'dica_titulo' => 'Se está começando', 'dica_texto' => 'Reze uma dezena.']);
        $terco->passos()->createMany([
            ['ordem' => 2, 'quando' => 'Na primeira conta grande', 'faz' => 'Reze um Pai-Nosso.', 'conta' => 'g1'],
            ['ordem' => 1, 'quando' => 'Na cruz', 'faz' => "Faça o Sinal da Cruz.\n\nEm nome do Pai", 'conta' => 'cruz'],
        ]);
        $terco->oracoes()->attach($this->conteudo('oracoes', 'essenciais', 'Pai-Nosso')->id, ['ordem' => 1]);
        $terco->oracoes()->attach($this->conteudo('oracoes', 'essenciais', 'Credo escondido', Estado::Rascunho)->id, ['ordem' => 2]);

        return $terco;
    }

    private function misterios(): void
    {
        foreach (['ministerio' => ['Mistérios luminosos', 'qui'], 'infancia' => ['Mistérios gozosos', 'seg,sab']] as $slug => [$nome, $dias]) {
            $this->secao('jesus', $slug)->misterios()->create(compact('nome', 'dias'));
        }
        $this->conteudo('jesus', 'infancia', 'A Anunciação', mais: ['referencia' => 'Lucas 1,26-38'])->acontecimento()->create(['misterio' => 1, 'fruto' => 'humildade']);
        $this->conteudo('jesus', 'infancia', 'Fora do terço')->acontecimento()->create([]);
        $this->conteudo('jesus', 'infancia', 'A Visitação', Estado::Revisao)->acontecimento()->create(['misterio' => 2]);
        $this->conteudo('jesus', 'ministerio', 'O Batismo')->acontecimento()->create(['misterio' => 1]);
    }

    public function test_cada_passo_diz_quando_e_o_que_rezar_na_ordem_com_a_conta_do_desenho(): void
    {
        $this->completo();

        $this->get('/oracoes/santo-terco')->assertOk()
            ->assertSeeInOrder(['O Santo Terço', 'Primeiro parágrafo', 'data-conta="cruz"', 'Na cruz', 'Faça o Sinal da Cruz.', '<em>Em nome do Pai</em>', 'data-conta="g1"', 'Na primeira conta grande', 'Reze um Pai-Nosso.', 'Se está começando', 'Reze uma dezena.', 'Orações usadas neste terço', 'Pai-Nosso'], false)
            ->assertSee('data-c="cruz"', false)->assertSee('/oracoes/pai-nosso')->assertDontSee('Credo escondido')->assertDontSee('noindex');
    }

    public function test_santo_terco_mostra_os_misterios_do_dia_e_leva_ao_acontecimento(): void
    {
        $this->completo();
        $this->misterios();

        // 22h30 de quinta em São Paulo já é sexta em Londres: vale o dia do Brasil.
        $this->travelTo(now()->parse('2027-01-07 22:30', 'America/Sao_Paulo'));
        $html = $this->get('/oracoes/santo-terco')->assertSeeInOrder(['Mistérios gozosos', 'segunda e sábado', '1º', 'A Anunciação', 'Lucas 1,26-38', 'Fruto: humildade', 'Mistérios luminosos', 'O Batismo'])
            ->assertSee(route('jesus.ler', 'a-anunciacao'))->assertDontSee('Fora do terço')->assertDontSee('A Visitação')->getContent();
        $this->assertSame(1, substr_count($html, '>Hoje<'));
        $this->assertMatchesRegularExpression('~data-hoje="true"[^>]*>.{0,120}Mistérios luminosos~s', $html);

        $this->terco('misericordia', 'Terço da Divina Misericórdia');
        $this->get('/oracoes/misericordia')->assertDontSee('Mistérios gozosos');
    }

    public function test_sem_misterio_publicado_a_secao_avisa_em_breve(): void
    {
        $this->completo();
        $this->get('/oracoes/santo-terco')->assertSeeInOrder(['Os vinte mistérios', 'Em breve']);
    }

    public function test_coroa_das_sete_dores_mostra_as_dores_em_ordem_e_o_desenho_dela(): void
    {
        $terco = $this->completo('sete-dores', 'Coroa das Sete Dores');
        $terco->meditacoes()->createMany([['ordem' => 2, 'titulo' => 'A fuga', 'texto' => 'Texto dois'], ['ordem' => 1, 'titulo' => 'A profecia', 'referencia' => 'Lucas 2,35', 'texto' => 'Texto um']]);

        $sete = $this->get('/oracoes/sete-dores')->assertSeeInOrder(['As sete dores de Maria', '1ª', 'A profecia', 'Texto um', 'Lucas 2,35', '2ª', 'A fuga'])->getContent();
        $this->assertSame(7 * 8 - 1, substr_count($sete, 'data-c="dezena"') + substr_count($sete, 'data-c="demais"') + substr_count($sete, 'data-c="resto"'));
    }

    public function test_terco_nao_publicado_aparece_como_em_breve(): void
    {
        $this->terco('santo-terco', 'O Santo Terço', Estado::Revisao)->passos()->create(['ordem' => 1, 'quando' => 'Escondido', 'faz' => 'x']);

        $this->conteudo('oracoes', 'essenciais', 'Credo');
        $this->get('/oracoes')->assertSee('O Santo Terço');
        $this->get('/oracoes/santo-terco')->assertOk()->assertSee('O Santo Terço')->assertSee('Em breve')->assertDontSee('Escondido')->assertSee('noindex');
        $this->get('/oracoes/nao-existe')->assertNotFound();
    }

    private function dados(array $mais = []): array
    {
        return $mais + ['acao' => 'publicar', 'revisor' => 'Pe. João', 'titulo' => 'O Santo Terço', 'chamada' => 'Chamada do cartão', 'introducao' => 'Apresentação',
            'passos' => [['quando' => 'Na cruz', 'faz' => 'Sinal da Cruz', 'conta' => 'cruz'], ['quando' => 'Na conta', 'faz' => 'Pai-Nosso', 'conta' => '']]];
    }

    public function test_painel_publica_o_terco_com_passos_meditacoes_e_oracoes(): void
    {
        $this->actingAs($this->admin());
        $terco = $this->terco('santo-terco', 'O Santo Terço', Estado::Rascunho);
        [$a, $b] = [$this->conteudo('oracoes', 'essenciais', 'Credo', mais: ['ordem' => 1]), $this->conteudo('oracoes', 'essenciais', 'Salve Rainha', mais: ['ordem' => 2])];

        $this->get('/admin/tercos')->assertOk()->assertSee('O Santo Terço')->assertSee($terco->urlNoPainel());
        $this->get($terco->urlNoPainel())->assertOk()->assertSee('Como rezar')->assertSee('Adicionar passo')->assertSee('Adicionar meditação')->assertSee('Salve Rainha');

        $this->put($terco->urlNoPainel(), $this->dados(['oracoes' => [$b->id, $a->id], 'meditacoes' => [['titulo' => 'Uma', 'texto' => 'Texto da meditação', 'referencia' => '']]]))->assertSessionHasNoErrors()->assertSessionHas('recado', 'Publicado.');
        $this->assertSame(['Credo', 'Salve Rainha'], $terco->oracoes()->pluck('titulo')->all());
        $this->get('/oracoes/santo-terco')->assertSeeInOrder(['Na cruz', 'Na conta', 'Texto da meditação', 'Credo']);
    }

    public function test_painel_reordena_e_remove_passos(): void
    {
        $this->actingAs($this->admin());
        $terco = $this->completo();

        // A ordem é a da tela, não a das chaves. Passo em branco sai.
        $this->put($terco->urlNoPainel(), $this->dados(['passos' => [7 => ['quando' => 'Novo primeiro', 'faz' => 'a'], 2 => ['quando' => 'Segundo', 'faz' => 'b'], 9 => ['quando' => ' ', 'faz' => '']]]))->assertSessionHasNoErrors();

        $this->assertSame([1 => 'Novo primeiro', 2 => 'Segundo'], $terco->passos()->pluck('quando', 'ordem')->all());
    }

    public function test_publicar_exige_passos_completos_e_rascunho_nao(): void
    {
        $this->actingAs($this->admin());
        $url = $this->terco('santo-terco', 'O Santo Terço', Estado::Rascunho)->urlNoPainel();

        $this->put($url, $this->dados(['passos' => []]))->assertSessionHasErrors('passos');
        $this->put($url, $this->dados(['passos' => [['quando' => 'Na cruz', 'faz' => '']], 'introducao' => '', 'chamada' => '']))->assertSessionHasErrors(['passos.0.faz', 'introducao', 'chamada']);
        $this->put($url, $this->dados(['passos' => [['quando' => 'x', 'faz' => 'y', 'conta' => 'inventada']], 'oracoes' => [$this->conteudo('jesus', 'quem', 'Não é oração')->id]]))->assertSessionHasErrors(['passos.0.conta', 'oracoes.0']);
        $this->put($url, $this->dados(['acao' => 'rascunho', 'passos' => [['quando' => 'Só isto', 'faz' => '']], 'introducao' => '', 'chamada' => '']))->assertSessionHasNoErrors();
        $this->assertFalse(Terco::sole()->publicado());
    }

    public function test_novo_terco_ganha_endereco_livre_e_previa_nao_grava(): void
    {
        $this->actingAs($this->admin());
        $this->conteudo('oracoes', 'essenciais', 'Terço das Lágrimas');

        $this->get('/admin/tercos/novo')->assertOk()->assertSee('Novo terço');
        $this->post('/admin/tercos', $this->dados(['titulo' => 'Terço das Lágrimas', 'acao' => 'ver']))->assertOk()->assertSee('Na cruz')->assertDontSee('noindex');
        $this->assertSame(0, Terco::count());

        $this->post('/admin/tercos', $this->dados(['titulo' => 'Terço das Lágrimas']))->assertSessionHasNoErrors();
        $this->assertSame('terco-das-lagrimas-2', Terco::sole()->slug);
        $this->get('/oracoes/terco-das-lagrimas-2')->assertOk()->assertSee('Na cruz');
    }

    public function test_visao_geral_lista_terco_por_terminar_e_recem_publicado(): void
    {
        $this->actingAs($this->admin());
        $this->terco('sete-dores', 'Coroa das Sete Dores', Estado::Revisao);
        $this->terco('santo-terco', 'O Santo Terço');

        $this->get('/admin')->assertSee('Coroa das Sete Dores')->assertSee('O Santo Terço')->assertSee('Terços');
    }
}
