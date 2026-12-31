<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HT01: projeto e visual base. */
class VisualBaseTest extends TestCase
{
    use RefreshDatabase;

    private function barra(): string
    {
        preg_match('~<header class="cabeca">.*?</header>~s', $this->get('/')->assertOk()->getContent(), $m);

        return $m[0];
    }

    public function test_a_barra_comeca_por_inicio_e_nao_tem_o_nome_do_site(): void
    {
        preg_match_all('~class="topo[^"]*"[^>]*>\s*([^<]+?)\s*<~', $this->barra(), $m);

        $this->assertSame(['Início', 'Bíblia', 'Cristo e os santos', 'Orações', 'Missa', 'Reflexões'], $m[1]);
        $this->assertStringNotContainsStringIgnoringCase('estrada para o céu', $this->barra());
    }

    public function test_o_rodape_tem_os_sete_links_e_o_instagram(): void
    {
        preg_match('~<footer class="rodape".*?</footer>~s', $this->get('/')->getContent(), $m);

        foreach (['biblia', 'jesus', 'maria', 'santos', 'oracoes', 'missa', 'reflexoes'] as $rota) {
            $this->assertStringContainsString('href="'.url($rota).'"', $m[0]);
        }
        $this->assertStringContainsString('https://www.instagram.com/estradaparao.ceu', $m[0]);
    }

    public function test_o_seletor_de_teste_do_prototipo_nao_existe_no_sistema(): void
    {
        $this->get('/')->assertDontSee('Visitante')->assertDontSee('Visualização de teste');
    }

    public function test_o_tema_e_escolhido_antes_do_css_para_a_pagina_nao_piscar(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertLessThan(strpos($html, '</head>'), strpos($html, "localStorage.getItem('tema')"));
        // O padrão é o claro: a preferência do aparelho não liga o escuro sozinha.
        $this->assertStringNotContainsString('prefers-color-scheme', $html);
        $this->assertLessThan(strpos($html, 'rel="stylesheet"') ?: PHP_INT_MAX, strpos($html, "localStorage.getItem('tema')"));
    }

    public function test_texto_que_depende_do_victor_aparece_marcado_como_pendente(): void
    {
        $this->get('/')->assertSee('Texto pendente: frase de abertura')->assertSee('Texto pendente: frase do rodapé');
    }

    public function test_em_producao_o_visitante_nao_ve_marca_de_texto_pendente(): void
    {
        $this->app['env'] = 'production';

        $this->get('https://localhost/')->assertOk()->assertDontSee('Texto pendente');
    }

    public function test_texto_preenchido_aparece_no_lugar_da_marca(): void
    {
        config(['textos.inicio.frase' => 'Frase escrita pelo Victor']);

        $this->get('/')->assertSee('Frase escrita pelo Victor')->assertDontSee('Texto pendente: frase de abertura');
    }

    public function test_o_exemplo_de_configuracao_nao_tem_segredo_e_o_env_fica_fora_do_git(): void
    {
        $exemplo = file_get_contents(base_path('.env.example'));

        foreach (['APP_KEY', 'GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_SECRET', 'ADMIN_EMAIL'] as $nome) {
            $this->assertMatchesRegularExpression("/^$nome=\s*$/m", $exemplo);
        }
        $this->assertMatchesRegularExpression('/^\/?\.env$/m', file_get_contents(base_path('.gitignore')));
    }

    public function test_as_fontes_vem_do_proprio_site(): void
    {
        $this->get('/')->assertDontSee('fonts.googleapis.com');
    }
}
