<?php

namespace Tests\Feature;

use App\Enums\Estado;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HT05: endereços e compartilhamento. */
class EnderecosTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, string> nome da propriedade => conteúdo já decodificado */
    private function metas(string $endereco): array
    {
        $html = $this->get($endereco)->assertOk()->getContent();
        preg_match_all('~<meta (?:name|property)="([^"]+)" content="([^"]*)"~', $html, $m);
        $metas = array_map(fn ($v) => html_entity_decode($v, ENT_QUOTES), array_combine($m[1], $m[2]));
        preg_match('~<title>(.*?)</title>~', $html, $titulo);
        preg_match('~<link rel="canonical" href="([^"]+)"~', $html, $canonico);

        return $metas + ['title' => html_entity_decode($titulo[1], ENT_QUOTES), 'canonical' => $canonico[1] ?? null];
    }

    public function test_cada_pagina_tem_titulo_descricao_e_imagem_proprios(): void
    {
        config(['textos.descricao' => 'Descrição do site', 'textos.biblia.abertura' => 'Abertura da Bíblia']);
        $this->livro('Tobias', estado: Estado::Publicado, mais: ['resumo' => 'Resumo do livro']);
        $this->capitulo(14, mais: ['resumo' => 'Resumo do catorze']);
        $this->conteudo('jesus', 'quem', 'Verdadeiro Deus', mais: ['chamada' => 'Chamada do cartão']);

        $paginas = ['/' => 'Descrição do site', '/biblia' => 'Abertura da Bíblia', '/biblia/tobias' => 'Resumo do livro', '/biblia/tobias/14' => 'Resumo do catorze', '/jesus/verdadeiro-deus' => 'Chamada do cartão'];
        $vistos = [];
        foreach ($paginas as $endereco => $descricao) {
            $metas = $this->metas($endereco);
            $this->assertSame([$descricao, $descricao, url($endereco), url($endereco)], [$metas['description'], $metas['og:description'], $metas['og:url'], $metas['canonical']], $endereco);
            $vistos['titulo'][] = $metas['title'];
            $vistos['og'][] = $metas['og:title'];
            $vistos['imagem'][] = $metas['og:image'];
        }
        foreach ($vistos as $qual => $valores) {
            $this->assertCount(count($paginas), array_unique($valores), $qual);
        }
    }

    public function test_imagem_de_compartilhar_sai_no_tamanho_certo_e_so_com_endereco_assinado(): void
    {
        $this->capitulo(14, mais: ['titulo' => 'O Fim da Jornada, a Fé que Persevera e a Herança do Bem']);
        $imagem = $this->metas('/biblia/tobias/14')['og:image'];

        $resposta = $this->get($imagem)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->assertStringContainsString('max-age=', $resposta->headers->get('Cache-Control'));
        $this->assertSame([1200, 630], array_slice(getimagesizefromstring($resposta->getContent()), 0, 2));
        $this->assertLessThan(300_000, strlen($resposta->getContent()));

        $this->get(preg_replace('/titulo=[^&]+/', 'titulo=Outro', $imagem))->assertForbidden();
    }

    public function test_imagem_aguenta_titulo_enorme_e_uma_palavra_sem_espaco(): void
    {
        foreach ([str_repeat('Título muito comprido ', 7), str_repeat('a', 150)] as $titulo) {
            $slug = $this->conteudo('jesus', 'quem', trim($titulo), mais: ['slug' => 's'.strlen($titulo)])->slug;
            $this->get($this->metas("/jesus/$slug")['og:image'])->assertOk();
        }
    }

    public function test_descricao_pendente_nao_sai_vazia_nem_com_o_aviso(): void
    {
        $html = $this->get('/santos')->getContent();
        $this->assertStringNotContainsString('name="description"', $html);
        $this->assertStringNotContainsString('og:description', $html);
    }

    public function test_texto_do_banco_nas_etiquetas_sai_escapado(): void
    {
        $this->conteudo('jesus', 'quem', 'Aspas "e" <b>', mais: ['slug' => 'aspas', 'chamada' => '"><script>alert(1)</script>']);

        $this->get('/jesus/aspas')->assertDontSee('<script>alert(1)', false);
        $this->assertSame('"><script>alert(1)</script>', $this->metas('/jesus/aspas')['og:description']);
    }

    public function test_sitemap_so_traz_o_que_esta_publicado(): void
    {
        $this->capitulo(14);
        $this->capitulo(13, Estado::Rascunho);
        $this->livro('Rute');
        $this->conteudo('jesus', 'quem', 'Verdadeiro Deus');
        $this->conteudo('jesus', 'quem', 'Verdadeiro Homem', Estado::Revisao);
        $this->conteudo('missa', 'ritos-iniciais', 'Glória');
        $this->conteudo('santos', 'santos', 'Santa Inês', Estado::Rascunho);
        $this->terco('sete-dores', 'Sete Dores', Estado::Rascunho);

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
        $enderecos = array_map('strval', iterator_to_array(simplexml_load_string($xml)->xpath('//*[local-name()="loc"]')));

        $esperados = array_map(url(...), ['/', '/biblia', '/biblia/tobias', '/biblia/tobias/14', '/jesus', '/jesus/verdadeiro-deus', '/missa']);
        $this->assertEqualsCanonicalizing($esperados, $enderecos);
        foreach ($enderecos as $endereco) {
            $this->get($endereco)->assertOk()->assertDontSee('noindex');
        }
    }

    public function test_robots_aponta_o_sitemap_e_nao_entrega_o_endereco_do_painel(): void
    {
        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')->assertSee('Sitemap: '.url('sitemap.xml'))->assertDontSee('admin');
    }

    public function test_pagina_nao_encontrada_mostra_o_caminho_de_volta(): void
    {
        $this->capitulo(13, Estado::Rascunho);

        foreach (['/nao-existe', '/biblia/tobias/13', '/jesus/nada'] as $endereco) {
            $this->get($endereco)->assertNotFound()->assertSee('Página não encontrada')->assertSee('href="'.url('/').'"', false)
                ->assertSee('class="menu"', false)->assertSee('content="noindex"', false)->assertDontSee('og:image')->assertDontSee('Título do capítulo');
        }
        $this->actingAs($this->admin())->get('/admin/nao-existe')->assertNotFound()->assertSee('Voltar ao painel')->assertDontSee('class="menu"', false);
    }

    #[DataProvider('erros')]
    public function test_erros_aparecem_em_portugues_e_sem_detalhes(int $codigo, string $titulo): void
    {
        config(['app.debug' => false]);
        Route::get('/quebra', fn () => $codigo === 500 ? throw new \RuntimeException('detalhe secreto') : abort($codigo, 'detalhe secreto'));

        $this->get('/quebra')->assertStatus($codigo)->assertSee($titulo)->assertDontSee('detalhe secreto')->assertSee('lang="pt-BR"', false);
    }

    public static function erros(): array
    {
        return [[403, 'Acesso não permitido'], [419, 'A página expirou'], [429, 'Muitas tentativas'], [500, 'Algo deu errado'], [503, 'Site em manutenção']];
    }
}
