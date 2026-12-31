<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route as Rota;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as ContaGoogle;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HT03 e HU05: só o administrador entra, e só com o Google. */
class AcessoTest extends TestCase
{
    use RefreshDatabase;

    private const ABERTAS = ['painel.entrar', 'painel.google', 'painel.google.retorno'];

    private function voltarDoGoogle(string $email = 'dono@exemplo.com', string $id = 'g-1', bool $verificado = true)
    {
        Socialite::fake('google', (new ContaGoogle)->setRaw(['sub' => $id, 'email_verified' => $verificado])->map(['id' => $id, 'name' => 'Conta', 'email' => $email]));

        return $this->get('/admin/entrar/google/retorno');
    }

    /** @return Collection<int, Rota> */
    private function rotasDoPainel(): Collection
    {
        return collect(Route::getRoutes()->getRoutes())->filter(fn (Rota $r) => preg_match('~^admin(/|$)~', $r->uri()));
    }

    private function percorrer(callable $confere): void
    {
        $fechadas = $this->rotasDoPainel()->reject(fn (Rota $r) => in_array($r->getName(), self::ABERTAS, true));
        $this->assertNotEmpty($fechadas);
        foreach ($fechadas as $rota) {
            $endereco = '/'.preg_replace('~\{[^}]+\}~', '1', str_replace('{categoria}', 'jesus', $rota->uri()));
            foreach (array_diff($rota->methods(), ['HEAD']) as $metodo) {
                $confere($this->call($metodo, $endereco), "$metodo $endereco");
            }
        }
    }

    public function test_nenhuma_rota_do_painel_abre_sem_entrar(): void
    {
        $this->percorrer(fn ($resposta, $rota) => $this->assertSame(route('painel.entrar'), $resposta->headers->get('Location'), $rota));
    }

    #[DataProvider('semPermissao')]
    public function test_quem_perdeu_a_permissao_sai_na_hora(array $mudar): void
    {
        $user = $this->admin($mudar);
        $this->percorrer(function ($resposta, $rota) use ($user) {
            $this->assertSame(route('painel.entrar'), $resposta->headers->get('Location'), $rota);
            $this->actingAs($user);
        });
        $this->actingAs($user)->get('/admin')->assertRedirect(route('painel.entrar'));
        $this->assertGuest();
    }

    public static function semPermissao(): array
    {
        return ['inativo' => [['ativo' => false]], 'revisor' => [['papel' => 'revisor']]];
    }

    public function test_a_tela_de_entrada_so_tem_o_botao_do_google(): void
    {
        $this->get('/admin/entrar')->assertOk()->assertSee('Entrar com o Google')->assertDontSee('type="password"', false)->assertDontSee('type="email"', false)->assertDontSee('Cadastr');
    }

    public function test_pede_ao_google_so_nome_e_email(): void
    {
        config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'segredo']);
        $destino = $this->get('/admin/entrar/google')->assertRedirect()->headers->get('Location');
        parse_str(parse_url($destino, PHP_URL_QUERY), $pedido);

        $this->assertStringStartsWith('https://accounts.google.com/', $destino);
        $this->assertEqualsCanonicalizing(['openid', 'profile', 'email'], explode(' ', $pedido['scope']));
        $this->assertNotEmpty($pedido['state']);
    }

    public function test_sem_credenciais_do_google_explica_em_vez_de_quebrar(): void
    {
        config(['services.google.client_id' => null]);

        $this->get('/admin/entrar/google')->assertRedirect(route('painel.entrar'));
        $this->get('/admin/entrar')->assertSee('ainda não foi configurada');
    }

    public function test_a_primeira_entrada_liga_a_conta_google_ao_email_cadastrado(): void
    {
        $user = $this->admin(['google_id' => null]);

        $this->voltarDoGoogle('Dono@Exemplo.com', 'g-99')->assertRedirect(route('painel.geral'));

        $this->assertAuthenticatedAs($user);
        $user->refresh();
        $this->assertSame('g-99', $user->google_id);
        $this->assertNotNull($user->ultimo_acesso_em);
    }

    public function test_depois_da_primeira_entrada_vale_a_conta_google_e_nao_o_email(): void
    {
        $user = $this->admin(['google_id' => 'g-1']);

        $this->voltarDoGoogle('dono@exemplo.com', 'outra-conta')->assertRedirect(route('painel.entrar'));
        $this->assertGuest();

        $this->voltarDoGoogle('novo-email@exemplo.com', 'g-1')->assertRedirect(route('painel.geral'));
        $this->assertAuthenticatedAs($user);
    }

    #[DataProvider('recusados')]
    public function test_recusa_com_aviso_claro(array $mudar, string $email, bool $verificado): void
    {
        $this->admin($mudar + ['google_id' => null]);

        $this->voltarDoGoogle($email, 'g-5', $verificado)->assertRedirect(route('painel.entrar'));

        $this->assertGuest();
        $this->get('/admin/entrar')->assertSee('Esta conta não tem acesso ao painel.');
        $this->assertSame(1, User::count());
        $this->assertNull(User::first()->google_id);
    }

    public static function recusados(): array
    {
        return [
            'e-mail não cadastrado' => [[], 'outro@exemplo.com', true],
            'inativo' => [['ativo' => false], 'dono@exemplo.com', true],
            'revisor' => [['papel' => 'revisor'], 'dono@exemplo.com', true],
            'e-mail não verificado' => [[], 'dono@exemplo.com', false],
        ];
    }

    public function test_entrada_cancelada_ou_vencida_volta_com_aviso(): void
    {
        $this->get('/admin/entrar/google/retorno?error=access_denied')->assertRedirect(route('painel.entrar'));
        $this->get('/admin/entrar')->assertSee('Não foi possível entrar.');

        Socialite::fake('google', fn () => throw new InvalidStateException);
        $this->get('/admin/entrar/google/retorno?code=x&state=y')->assertRedirect(route('painel.entrar'));
        $this->assertGuest();
    }

    public function test_depois_de_entrar_volta_para_a_pagina_pedida(): void
    {
        $this->admin();
        $this->get('/admin?origem=site')->assertRedirect(route('painel.entrar'));

        $this->voltarDoGoogle()->assertRedirect(url('/admin?origem=site'));
    }

    public function test_quem_ja_entrou_nao_ve_a_tela_de_entrada(): void
    {
        $this->actingAs($this->admin())->get('/admin/entrar')->assertRedirect(route('painel.geral'));
    }

    public function test_sair_encerra_o_acesso_e_so_por_post(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/sair')->assertStatus(405);

        $this->post('/admin/sair')->assertRedirect(route('painel.entrar'));

        $this->assertGuest();
        $this->get('/admin')->assertRedirect(route('painel.entrar'));
    }

    public function test_limita_as_tentativas_de_entrada(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->get('/admin/entrar/google/retorno?error=x')->assertRedirect();
        }

        $this->get('/admin/entrar/google/retorno?error=x')->assertStatus(429);
        $this->get('/admin/entrar/google')->assertStatus(429);
    }

    public function test_o_site_publico_nao_tem_link_de_entrada(): void
    {
        $this->get('/')->assertDontSee('/admin')->assertDontSee('Entrar com');
    }

    public function test_formulario_sem_o_codigo_de_protecao_e_recusado(): void
    {
        foreach ($this->rotasDoPainel() as $rota) {
            $this->assertContains('web', $rota->gatherMiddleware(), $rota->uri());
        }
        $this->assertSame([], app(PreventRequestForgery::class)->getExcludedPaths());
    }
}
