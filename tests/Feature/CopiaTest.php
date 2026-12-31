<?php

namespace Tests\Feature;

use App\Models\Capitulo;
use App\Models\Conteudo;
use App\Models\Foto;
use App\Support\CopiaDeSeguranca;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

/** HT06: cópia diária do banco e das fotos, restauração e aviso de falha. */
class CopiaTest extends TestCase
{
    // A restauração recria as tabelas: não cabe na transação do RefreshDatabase.
    use DatabaseMigrations;

    private string $pasta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->pasta = storage_path('framework/testing/copias-'.getmypid());
        config(['copia.pasta' => $this->pasta, 'copia.destino' => 'copias', 'copia.aviso' => 'dono@exemplo.com', 'mail.default' => 'array']);
        Storage::fake('copias', ['throw' => true]);
        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->pasta);
        // Em "production" o Laravel pergunta antes de desfazer as tabelas do teste.
        $this->app['env'] = 'testing';
        parent::tearDown();
    }

    private function conteudoDificil(): array
    {
        $foto = Foto::guardar('bytes da foto', "Autor d'Ávila. \"CC\"", 'Descrição');
        $texto = "Linha um;\nLinha dois; com 'aspas', \"duplas\", \\ barra, ç ã é 🙏 e NULL\r\n\n-- não é comentário;\n";
        $santo = $this->conteudo('santos', 'santos', 'Santa Inês', mais: ['texto' => $texto, 'foto_id' => $foto->id]);
        $this->capitulo(14);

        return [$texto, $santo, $foto];
    }

    public function test_copia_leva_banco_e_fotos_para_fora_e_a_restauracao_traz_tudo_de_volta(): void
    {
        [$texto, $santo, $foto] = $this->conteudoDificil();
        $capitulo = Capitulo::sole()->toArray();

        $this->artisan('copia:diaria')->assertSuccessful();
        $arquivo = Storage::disk('copias')->allFiles()[0];
        $this->assertMatchesRegularExpression('~^estrada-\d{4}-\d{2}-\d{2}-\d{6}\.zip$~', $arquivo);

        // O pior caso: textos apagados, foto perdida e um item criado depois da cópia.
        $santo->delete();
        Capitulo::query()->delete();
        Storage::disk('public')->delete($foto->arquivo);
        $this->conteudo('santos', 'santos', 'Criado depois');
        // Tabela de uma versão mais nova: se ficasse, a atualização seguinte não conseguiria criá-la.
        DB::statement('CREATE TABLE criada_depois (id int)');
        // Restaurar em um servidor com outro fuso não pode mudar as datas.
        DB::statement("SET time_zone = '+09:00'");

        $this->artisan('copia:restaurar', ['arquivo' => Storage::disk('copias')->path($arquivo), '--sim' => true])->assertSuccessful();

        $this->assertSame($texto, Conteudo::sole()->texto);
        $this->assertSame("Autor d'Ávila. \"CC\"", Conteudo::sole()->foto->credito);
        $this->assertEquals($capitulo, Capitulo::sole()->toArray());
        $this->assertSame('bytes da foto', Storage::disk('public')->get($foto->arquivo));
        $this->assertFalse(Schema::hasTable('criada_depois'));
        // As regras do banco também voltam.
        $this->assertStringContainsString('fotos_credito', DB::selectOne('SHOW CREATE TABLE fotos')->{'Create Table'});
        $this->get('/santos/santa-ines')->assertOk();
    }

    public function test_copia_nao_leva_as_sessoes(): void
    {
        DB::table('sessions')->insert(['id' => 'sessao-secreta', 'payload' => 'x', 'last_activity' => 1]);
        $this->artisan('copia:diaria')->assertSuccessful();

        $zip = new ZipArchive;
        $zip->open(Storage::disk('copias')->path(Storage::disk('copias')->allFiles()[0]));
        $sql = $zip->getFromName('banco.sql');
        $zip->close();
        $this->assertStringContainsString('CREATE TABLE `sessions`', $sql);
        $this->assertStringNotContainsString('sessao-secreta', $sql);
    }

    public function test_guarda_trinta_dias_fora_e_tres_copias_na_hospedagem(): void
    {
        foreach (range(1, 5) as $dia) {
            $this->travelTo("2027-01-0$dia 03:00");
            $this->artisan('copia:diaria')->assertSuccessful();
        }
        Storage::disk('copias')->put('outro-arquivo.txt', 'não é nosso');
        $this->travelTo('2027-02-02 03:00');
        $this->artisan('copia:diaria')->assertSuccessful();

        $this->assertSame(['estrada-2027-01-03-030000.zip', 'estrada-2027-01-04-030000.zip', 'estrada-2027-01-05-030000.zip', 'estrada-2027-02-02-030000.zip', 'outro-arquivo.txt'], Storage::disk('copias')->allFiles());
        $this->assertCount(3, glob("$this->pasta/estrada-*.zip"));
    }

    public function test_falha_no_destino_avisa_por_email_e_no_painel_e_guarda_a_copia_local(): void
    {
        $this->app['env'] = 'production';
        config(['copia.destino' => 'disco-que-nao-existe']);

        $this->artisan('copia:diaria')->assertFailed();

        $mensagem = Mail::mailer('array')->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
        $this->assertSame('dono@exemplo.com', $mensagem->getTo()[0]->getAddress());
        $this->assertStringContainsString('cópia de segurança', $mensagem->getSubject());
        $this->assertCount(1, glob("$this->pasta/estrada-*.zip"));
        $this->actingAs($this->admin())->get('https://localhost/admin')->assertSee('A última cópia de segurança falhou');
    }

    public function test_sem_destino_fora_da_hospedagem_conta_como_falha(): void
    {
        config(['copia.destino' => null]);
        $this->artisan('copia:diaria')->expectsOutputToContain('fora da hospedagem')->assertFailed();
    }

    public function test_email_que_nao_sai_nao_esconde_a_falha(): void
    {
        config(['copia.destino' => null, 'mail.default' => 'servidor-que-nao-existe']);
        $this->artisan('copia:diaria')->assertFailed();
        $this->assertNotNull(CopiaDeSeguranca::aviso());
    }

    public function test_painel_avisa_quando_a_copia_atrasa_e_se_cala_quando_esta_em_dia(): void
    {
        $this->app['env'] = 'production';
        $this->actingAs($this->admin());
        $this->get('https://localhost/admin')->assertSee('Nenhuma cópia de segurança foi feita ainda');

        $this->artisan('copia:diaria')->assertSuccessful();
        $this->get('https://localhost/admin')->assertDontSee('cópia de segurança');

        $this->travel(37)->hours();
        $this->get('https://localhost/admin')->assertSee('A cópia de segurança está atrasada');
    }

    public function test_restaurar_recusa_arquivo_estragado_sem_tocar_no_que_existe(): void
    {
        $this->capitulo(14);
        $this->artisan('copia:diaria');
        $bom = Storage::disk('copias')->path(Storage::disk('copias')->allFiles()[0]);
        File::ensureDirectoryExists($this->pasta);
        file_put_contents($ruim = "$this->pasta/ruim.zip", substr(file_get_contents($bom), 0, 900));
        $zip = new ZipArchive;
        $zip->open($outro = "$this->pasta/outro.zip", ZipArchive::CREATE);
        $zip->addFromString('../../fora.txt', 'x');
        $zip->close();

        foreach ([$ruim, $outro, "$this->pasta/nao-existe.zip"] as $arquivo) {
            $this->artisan('copia:restaurar', ['arquivo' => $arquivo, '--sim' => true])->assertFailed();
        }
        $this->assertSame(1, Capitulo::count());
    }

    public function test_restaurar_guarda_antes_uma_copia_do_estado_atual(): void
    {
        $this->capitulo(14);
        $this->artisan('copia:diaria');
        $this->travel(1)->minutes();
        $this->capitulo(15);

        $this->artisan('copia:restaurar', ['arquivo' => Storage::disk('copias')->path(Storage::disk('copias')->allFiles()[0]), '--sim' => true])->assertSuccessful();

        $this->assertSame(1, Capitulo::count());
        $this->assertCount(2, glob("$this->pasta/estrada-*.zip"));
    }
}
