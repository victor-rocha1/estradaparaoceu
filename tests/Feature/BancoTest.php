<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HT02: o que o banco cria e o que ele recusa, mesmo se o código falhar. */
class BancoTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLICADO = ['estado' => 'publicado', 'publicado_em' => '2027-01-01 10:00:00'];

    private function livro(array $dados = []): int
    {
        return DB::table('livros')->insertGetId($dados + ['slug' => 'tobias', 'nome' => 'Tobias', 'testamento' => 'AT', 'ordem' => 17]);
    }

    private function capitulo(int $livro, array $dados = []): int
    {
        return DB::table('capitulos')->insertGetId($dados + ['livro_id' => $livro, 'numero' => 14, 'titulo' => 'Título']);
    }

    private function secao(string $categoria = 'jesus'): int
    {
        return DB::table('secoes')->insertGetId(['categoria' => $categoria, 'slug' => 'grupo', 'nome' => 'Grupo', 'ordem' => 1]);
    }

    private function conteudo(int $secao, array $dados = []): int
    {
        return DB::table('conteudos')->insertGetId($dados + ['secao_id' => $secao, 'categoria' => 'jesus', 'slug' => 'item', 'titulo' => 'Item']);
    }

    private function foto(array $dados = []): int
    {
        return DB::table('fotos')->insertGetId($dados + ['arquivo' => 'a.webp', 'descricao' => 'Retrato', 'credito' => 'Autor. Domínio público.']);
    }

    private function recusa(callable $gravar): void
    {
        try {
            $gravar();
        } catch (QueryException) {
            $this->addToAssertionCount(1);

            return;
        }
        $this->fail('O banco aceitou uma gravação que devia recusar.');
    }

    public function test_cria_as_tabelas_do_plano_e_users_fica_sem_senha(): void
    {
        foreach (['users', 'fotos', 'livros', 'capitulos', 'passagens', 'secoes', 'conteudos', 'santos', 'marcas', 'conteudo_marcas', 'momentos_missa', 'acontecimentos', 'grupos_misterios', 'tercos', 'terco_passos', 'terco_meditacoes', 'terco_oracoes', 'inicio_cartoes', 'inicio_destaque'] as $tabela) {
            $this->assertTrue(Schema::hasTable($tabela), "Falta a tabela $tabela.");
        }
        $this->assertFalse(Schema::hasColumn('users', 'password'));
        $this->assertStringStartsWith('12.3', DB::selectOne('select version() v')->v);
    }

    public static function publicaveis(): array
    {
        return ['livro' => ['livros'], 'capítulo' => ['capitulos'], 'conteúdo' => ['conteudos'], 'terço' => ['tercos']];
    }

    private function gravar(string $tabela, array $dados): void
    {
        match ($tabela) {
            'livros' => $this->livro($dados),
            'capitulos' => $this->capitulo($this->livro(), $dados),
            'conteudos' => $this->conteudo($this->secao(), $dados),
            'tercos' => DB::table('tercos')->insert($dados + ['slug' => 'terco', 'titulo' => 'Terço']),
        };
    }

    #[DataProvider('publicaveis')]
    public function test_recusa_publicar_sem_revisor(string $tabela): void
    {
        $this->recusa(fn () => $this->gravar($tabela, self::PUBLICADO));
    }

    #[DataProvider('publicaveis')]
    public function test_recusa_revisor_so_com_espacos(string $tabela): void
    {
        $this->recusa(fn () => $this->gravar($tabela, self::PUBLICADO + ['revisor' => '   ']));
    }

    #[DataProvider('publicaveis')]
    public function test_recusa_estado_fora_da_lista(string $tabela): void
    {
        $this->recusa(fn () => $this->gravar($tabela, ['estado' => 'no-ar']));
    }

    #[DataProvider('publicaveis')]
    public function test_aceita_publicar_com_revisor(string $tabela): void
    {
        $this->gravar($tabela, self::PUBLICADO + ['revisor' => 'Pe. João']);

        $this->assertSame(1, DB::table($tabela)->where('estado', 'publicado')->count());
    }

    public function test_recusa_testamento_categoria_e_papel_fora_da_lista(): void
    {
        $this->recusa(fn () => $this->livro(['testamento' => 'XX']));
        $this->recusa(fn () => $this->secao('outra'));
        $this->recusa(fn () => DB::table('users')->insert(['name' => 'A', 'email' => 'a@a.test', 'papel' => 'dono']));
    }

    public function test_recusa_capitulo_repetido_ou_com_numero_zero(): void
    {
        $livro = $this->livro();
        $this->capitulo($livro);

        $this->recusa(fn () => $this->capitulo($livro));
        $this->recusa(fn () => $this->capitulo($livro, ['numero' => 0]));
    }

    public function test_recusa_foto_sem_credito(): void
    {
        $this->recusa(fn () => $this->foto(['credito' => '  ']));
    }

    public function test_recusa_conteudo_em_secao_de_outra_categoria(): void
    {
        $secao = $this->secao('maria');

        $this->recusa(fn () => $this->conteudo($secao));
    }

    public function test_recusa_dois_conteudos_com_o_mesmo_endereco_na_categoria(): void
    {
        $secao = $this->secao();
        $this->conteudo($secao);

        $this->recusa(fn () => $this->conteudo($secao));
    }

    public function test_recusa_apagar_livro_com_capitulos_e_foto_em_uso(): void
    {
        $livro = $this->livro();
        $this->capitulo($livro);
        $foto = $this->foto();
        $this->conteudo($this->secao(), ['foto_id' => $foto]);

        $this->recusa(fn () => DB::table('livros')->delete($livro));
        $this->recusa(fn () => DB::table('fotos')->delete($foto));
    }

    public function test_recusa_um_segundo_destaque(): void
    {
        DB::table('inicio_destaque')->insert(['id' => 1]);

        $this->recusa(fn () => DB::table('inicio_destaque')->insert(['id' => 2]));
        $this->recusa(fn () => DB::table('inicio_destaque')->insert(['id' => 1]));
    }

    public function test_apagar_capitulo_leva_as_passagens_junto(): void
    {
        $capitulo = $this->capitulo($this->livro());
        DB::table('passagens')->insert(['capitulo_id' => $capitulo, 'ordem' => 1, 'titulo' => 'P']);

        DB::table('capitulos')->delete($capitulo);

        $this->assertSame(0, DB::table('passagens')->count());
    }
}
