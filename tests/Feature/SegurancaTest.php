<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HT03: HTTPS, cabeçalhos e o painel fora dos buscadores. */
class SegurancaTest extends TestCase
{
    use RefreshDatabase;

    public function test_em_producao_so_atende_por_https(): void
    {
        $this->app['env'] = 'production';

        $this->get('http://localhost/admin/entrar?x=1')->assertStatus(301)->assertRedirect('https://localhost/admin/entrar?x=1');
        $this->get('https://localhost/admin/entrar')->assertOk()->assertHeader('Strict-Transport-Security');
    }

    public function test_fora_da_producao_nao_forca_https(): void
    {
        $this->get('http://localhost/admin/entrar')->assertOk()->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_so_roda_script_do_proprio_site(): void
    {
        $resposta = $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('Referrer-Policy');
        $regra = $resposta->headers->get('Content-Security-Policy');

        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-([^']+)';/", $regra);
        $this->assertStringContainsString("frame-ancestors 'self'", $regra);
        preg_match("/'nonce-([^']+)'/", $regra, $m);
        preg_match_all('/<script(?![^>]*src)[^>]*>/', $resposta->getContent(), $scripts);
        $this->assertNotEmpty($scripts[0]);
        foreach ($scripts[0] as $script) {
            $this->assertStringContainsString('nonce="'.$m[1].'"', $script);
        }
    }

    public function test_o_painel_fica_fora_dos_buscadores_e_do_cache(): void
    {
        foreach (['/admin', '/admin/entrar', '/admin/nao-existe'] as $endereco) {
            $resposta = $this->get($endereco)->assertHeader('X-Robots-Tag', 'noindex, nofollow');
            $this->assertStringContainsString('no-store', $resposta->headers->get('Cache-Control'));
        }
        $this->get('/')->assertHeaderMissing('X-Robots-Tag');
    }
}
