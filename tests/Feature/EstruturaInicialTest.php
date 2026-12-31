<?php

namespace Tests\Feature;

use App\Models\Conteudo;
use App\Models\Livro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** HT02: o site nasce só com a estrutura e os textos de Jesus, Maria e Missa, em revisão. */
class EstruturaInicialTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['painel.admin' => ['nome' => 'Dono', 'email' => 'Dono@Exemplo.test']]);
        $this->seed();
    }

    /** @return array<string, int> */
    private function contagem(): array
    {
        return collect(['users', 'livros', 'capitulos', 'secoes', 'conteudos', 'santos', 'marcas', 'momentos_missa', 'acontecimentos', 'grupos_misterios', 'tercos', 'terco_passos', 'terco_meditacoes', 'fotos', 'inicio_cartoes', 'inicio_destaque'])
            ->mapWithKeys(fn ($t) => [$t => DB::table($t)->count()])->all();
    }

    public function test_cria_a_estrutura(): void
    {
        $this->assertSame(46, Livro::where('testamento', 'AT')->count());
        $this->assertSame(27, Livro::where('testamento', 'NT')->count());
        $this->assertSame(4, DB::table('grupos_misterios')->count());
        $this->assertSame(['santo-terco', 'misericordia', 'sete-dores'], DB::table('tercos')->orderBy('ordem')->pluck('slug')->all());
        $this->assertSame(7, DB::table('inicio_cartoes')->count());
    }

    public function test_so_jesus_maria_e_missa_tem_texto_e_tudo_esta_em_revisao(): void
    {
        $this->assertEqualsCanonicalizing(['jesus', 'maria', 'missa'], Conteudo::distinct()->pluck('categoria')->map->value->all());
        $this->assertSame(['revisao'], DB::table('conteudos')->distinct()->pluck('estado')->all());
        $this->assertSame(0, Conteudo::publicados()->count());
        $this->assertSame(26, DB::table('acontecimentos')->count());
        $this->assertSame(20, DB::table('acontecimentos')->whereNotNull('misterio')->count());
        $this->assertSame(22, DB::table('momentos_missa')->count());
    }

    public function test_o_resto_nasce_vazio(): void
    {
        foreach (['capitulos', 'passagens', 'santos', 'fotos', 'terco_passos', 'terco_meditacoes', 'terco_oracoes'] as $tabela) {
            $this->assertSame(0, DB::table($tabela)->count(), $tabela);
        }
        $this->assertSame(0, Livro::whereNotNull('resumo')->count());
        $this->assertSame(0, DB::table('tercos')->whereNotNull('introducao')->count());
        $this->assertSame(0, DB::table('secoes')->whereIn('categoria', ['santos', 'oracoes', 'reflexoes'])->whereNotNull('texto')->count());
    }

    public function test_nenhum_texto_tem_html(): void
    {
        $this->assertSame(0, Conteudo::where('texto', 'like', '%<%')->orWhere('citacao', 'like', '%<%')->count());
    }

    public function test_rodar_de_novo_nao_duplica_nem_desfaz_o_que_foi_editado(): void
    {
        $antes = $this->contagem();
        Conteudo::where('slug', 'niceia')->update(['titulo' => 'Título editado']);
        DB::table('inicio_cartoes')->where('destino', 'missa')->update(['ordem' => 1]);

        $this->seed();

        $this->assertSame($antes, $this->contagem());
        $this->assertSame('Título editado', Conteudo::where('slug', 'niceia')->value('titulo'));
        $this->assertSame(1, DB::table('inicio_cartoes')->where('destino', 'missa')->value('ordem'));
    }

    public function test_cria_o_administrador_com_o_email_do_env(): void
    {
        $user = User::sole();

        $this->assertSame('dono@exemplo.test', $user->email);
        $this->assertTrue($user->ativo);
        $this->assertSame('admin', $user->papel);
    }

    public function test_sem_email_no_env_nao_cria_administrador(): void
    {
        User::query()->delete();
        config(['painel.admin.email' => null]);

        $this->seed();

        $this->assertSame(0, User::count());
    }
}
