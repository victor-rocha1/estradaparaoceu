<?php

namespace Tests\Feature;

use App\Enums\Estado;
use App\Models\Capitulo;
use App\Models\Livro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HU06: cadastrar, conferir e publicar capítulos. */
class PainelCapitulosTest extends TestCase
{
    use RefreshDatabase;

    private Livro $tobias;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->admin());
        $this->tobias = $this->livro();
    }

    private function dados(array $mudar = []): array
    {
        return array_replace([
            'acao' => 'rascunho', 'livro_id' => $this->tobias->id, 'numero' => '14', 'titulo' => 'O fim da jornada', 'resumo' => "Um\n\nDois", 'revisor' => '',
            'passagens' => [['versiculos' => '1-11', 'titulo' => 'Primeira', 'resumo' => 'R1', 'explicacao' => 'E1', 'catecismo' => 'CIC 1472', 'complemento' => 'C1']],
        ], $mudar);
    }

    public function test_salva_rascunho_so_com_numero_e_titulo(): void
    {
        $this->post('/admin/biblia/tobias', $this->dados(['resumo' => '', 'passagens' => [['titulo' => '', 'resumo' => '']]]))
            ->assertSessionHasNoErrors()->assertRedirect(url('/admin/biblia/tobias/14'))->assertSessionHas('recado', 'Rascunho salvo.');

        $capitulo = Capitulo::sole();
        $this->assertSame(Estado::Rascunho, $capitulo->estado);
        $this->assertCount(0, $capitulo->passagens);
    }

    public function test_marca_que_esta_com_o_revisor(): void
    {
        $this->post('/admin/biblia/tobias', $this->dados(['em_revisao' => '1']))->assertSessionHas('recado', 'Salvo. Está em revisão.');

        $this->assertSame(Estado::Revisao, Capitulo::sole()->estado);
        $this->get('/admin/biblia/tobias/14')->assertSee('Em revisão')->assertSee('name="em_revisao" value="1" checked', false);
    }

    #[DataProvider('numerosRuins')]
    public function test_recusa_numero_invalido_junto_do_campo_sem_perder_o_que_foi_digitado(string $numero, string $aviso): void
    {
        $this->capitulo(14, Estado::Rascunho);

        $this->from('/admin/biblia/tobias/novo')->post('/admin/biblia/tobias', $this->dados(['numero' => $numero, 'titulo' => 'Título digitado']))
            ->assertRedirect('/admin/biblia/tobias/novo');

        $this->get('/admin/biblia/tobias/novo')->assertSee($aviso)->assertSee('Título digitado')->assertSee('Primeira')->assertSee('aria-invalid="true"', false);
        $this->assertSame(1, Capitulo::count());
    }

    public static function numerosRuins(): array
    {
        return ['repetido' => ['14', 'O capítulo 14 já existe. Abra-o para editar.'], 'vazio' => ['', 'Informe o número do capítulo.'], 'zero' => ['0', 'Use um número inteiro.'], 'letra' => ['dez', 'Use um número inteiro.']];
    }

    public function test_o_mesmo_numero_vale_em_outro_livro(): void
    {
        $this->capitulo(14);
        $jonas = $this->livro('Jonas');

        $this->post('/admin/biblia/jonas', $this->dados(['livro_id' => $jonas->id]))->assertSessionHasNoErrors();

        $this->assertSame(1, $jonas->capitulos()->count());
    }

    public function test_publicar_exige_revisor_e_os_textos(): void
    {
        $this->post('/admin/biblia/tobias', $this->dados(['acao' => 'publicar', 'resumo' => '', 'revisor' => '   ', 'passagens' => [['titulo' => 'Só o título']]]))
            ->assertSessionHasErrors(['resumo', 'revisor', 'passagens.0.resumo', 'passagens.0.explicacao'])->assertSessionDoesntHaveErrors(['titulo', 'passagens.0.catecismo']);
        $this->assertSame(0, Capitulo::count());

        $this->post('/admin/biblia/tobias', $this->dados(['acao' => 'publicar', 'revisor' => 'Pe. João', 'passagens' => []]))->assertSessionHasErrors('passagens');
    }

    public function test_o_trecho_do_catecismo_precisa_do_numero_do_paragrafo(): void
    {
        $dados = $this->dados(['acao' => 'publicar', 'revisor' => 'Pe. João']);
        $dados['passagens'][0]['catecismo'] = 'Trecho sem número';

        $this->post('/admin/biblia/tobias', $dados)->assertSessionHasErrors('passagens.0.catecismo');
    }

    public function test_publica_e_o_site_mostra_logo_em_seguida(): void
    {
        $this->post('/admin/biblia/tobias', $this->dados(['acao' => 'publicar', 'revisor' => 'Pe. João']))->assertSessionHasNoErrors()->assertSessionHas('recado', 'Publicado.');

        $capitulo = Capitulo::sole();
        $this->assertSame([Estado::Publicado, 'Pe. João', auth()->id()], [$capitulo->estado, $capitulo->revisor, $capitulo->publicado_por]);
        $this->get('/biblia/tobias/14')->assertOk()->assertSee('O fim da jornada')->assertDontSee('Pe. João');

        $this->put('/admin/biblia/tobias/14', $this->dados(['acao' => 'publicar', 'revisor' => 'Pe. João', 'titulo' => 'Título corrigido']))->assertSessionHas('recado', 'Salvo no site.');
        $this->get('/biblia/tobias/14')->assertSee('Título corrigido');
    }

    public function test_despublicar_tira_do_site_e_guarda_o_texto(): void
    {
        $this->capitulo(14);
        $this->get('/admin/biblia/tobias/14')->assertSee('Despublicar')->assertSee('Salvar no site');

        $this->put('/admin/biblia/tobias/14', $this->dados(['acao' => 'tirar', 'titulo' => 'Continua guardado']))->assertSessionHas('recado', 'Despublicado. O texto continua aqui.');

        $capitulo = Capitulo::sole();
        $this->assertSame([Estado::Rascunho, 'Continua guardado', 1], [$capitulo->estado, $capitulo->titulo, $capitulo->passagens()->count()]);
        $this->get('/biblia/tobias/14')->assertNotFound();
    }

    public function test_inclui_remove_e_reordena_passagens(): void
    {
        $this->capitulo(14, Estado::Rascunho);
        $parte = fn ($t) => ['titulo' => $t, 'resumo' => 'R', 'explicacao' => 'E'];

        // A ordem em que os campos chegam é a ordem da tela, qualquer que seja o número de cada parte.
        $this->put('/admin/biblia/tobias/14', $this->dados(['passagens' => [5 => $parte('Terceira'), 0 => $parte('Primeira'), 2 => $parte('')]]))->assertSessionHasNoErrors();
        $this->assertSame(['Terceira', 'Primeira', ''], Capitulo::sole()->passagens->pluck('titulo')->all());

        $this->put('/admin/biblia/tobias/14', $this->dados(['passagens' => [0 => $parte('Primeira')]]));
        $this->assertSame(['Primeira'], Capitulo::sole()->passagens->pluck('titulo')->all());
    }

    public function test_guarda_o_texto_sem_html(): void
    {
        $this->post('/admin/biblia/tobias', $this->dados(['titulo' => '<b>Título</b>', 'resumo' => '<script>alert(1)</script>Oi']));

        $this->assertSame(['Título', 'alert(1)Oi'], [Capitulo::sole()->titulo, Capitulo::sole()->resumo]);
    }

    public function test_a_previa_mostra_a_pagina_e_nao_grava_nada(): void
    {
        $this->capitulo(14, Estado::Rascunho);

        $this->put('/admin/biblia/tobias/14', $this->dados(['acao' => 'ver', 'titulo' => 'Título da prévia', 'passagens' => [['titulo' => 'Passagem da prévia']]]))
            ->assertOk()->assertSee('Título da prévia')->assertSee('Passagem da prévia')->assertDontSee('class="botao cheio editar"', false);
        $this->post('/admin/biblia/tobias', $this->dados(['acao' => 'ver', 'numero' => '15']))->assertOk()->assertSee('O fim da jornada');

        $capitulo = Capitulo::sole();
        $this->assertSame([14, 'Título do capítulo 14', Estado::Rascunho, 'Passagem um'], [$capitulo->numero, $capitulo->titulo, $capitulo->estado, $capitulo->passagens->sole()->titulo]);
    }

    public function test_previa_incompleta_diz_o_que_falta(): void
    {
        $this->post('/admin/biblia/tobias', $this->dados(['acao' => 'ver', 'titulo' => '']))->assertStatus(422)->assertSee('Dê um título');
    }

    public function test_lista_os_capitulos_do_livro_pelo_numero(): void
    {
        $this->capitulo(10, Estado::Rascunho);
        $this->capitulo(2);

        $this->get('/admin/biblia/tobias')->assertOk()->assertSeeInOrder(['Tobias 2', 'Publicado', 'Tobias 10', 'Rascunho'])->assertSee('Novo capítulo');
        $this->get('/admin/biblia')->assertOk()->assertSee('Tobias')->assertSee('2 capítulos, 1 publicado');
    }

    public function test_edita_o_resumo_do_livro(): void
    {
        $this->put('/admin/biblia/tobias/livro', ['acao' => 'publicar', 'nome' => 'Tobias', 'testamento' => 'AT', 'resumo' => 'Resumo do livro', 'revisor' => ''])->assertSessionHasErrors('revisor');
        $this->put('/admin/biblia/tobias/livro', ['acao' => 'publicar', 'nome' => 'Tobias', 'testamento' => 'AT', 'resumo' => 'Resumo do livro', 'revisor' => 'Pe. João'])->assertSessionHasNoErrors();

        $this->assertSame(['Resumo do livro', Estado::Publicado], [$this->tobias->fresh()->resumo, $this->tobias->fresh()->estado]);
        $this->get('/admin/biblia/tobias/livro')->assertOk()->assertSee('Resumo do livro');
    }

    public function test_capitulo_que_nao_existe_ou_e_de_outro_livro_nao_abre(): void
    {
        $this->capitulo(14);
        $this->livro('Jonas');

        $this->get('/admin/biblia/jonas/14')->assertNotFound();
        $this->get('/admin/biblia/tobias/99')->assertNotFound();
    }

    public function test_o_botao_editar_do_site_so_aparece_para_o_administrador(): void
    {
        $capitulo = $this->capitulo(14);
        $botao = 'href="'.$capitulo->urlNoPainel().'"';

        $this->get('/biblia/tobias/14')->assertSee($botao, false);
        auth()->logout();
        $this->get('/biblia/tobias/14')->assertDontSee($botao, false)->assertDontSee('/admin');
        $this->get($capitulo->urlNoPainel())->assertRedirect(route('painel.entrar'));
    }

    public function test_erro_de_validacao_aparece_em_portugues_ao_lado_do_campo(): void
    {
        $this->followingRedirects()->from('/admin/biblia/tobias/novo')
            ->post('/admin/biblia/tobias', $this->dados(['titulo' => str_repeat('a', 400), 'numero' => 'x', 'passagens' => [['resumo' => str_repeat('b', 20001)]]]))
            ->assertSee('Use no máximo')->assertSee('Use um número inteiro.')->assertDontSee('validation.');
    }
}
