<?php

namespace Tests\Feature;

use App\Models\Conteudo;
use App\Models\Foto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** HT04: enviar fotos. HU07: a foto do santo exige crédito, licença e descrição. */
class FotosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->secao('santos', 'santos');
    }

    private function dados(array $mais = []): array
    {
        return $mais + ['acao' => 'publicar', 'secao_id' => $this->secao('santos', 'santos')->id, 'titulo' => 'Santa Teresinha', 'festa' => '1º de outubro', 'texto' => 'Vida', 'revisor' => 'Pe. João',
            'foto_credito' => 'Céline Martin. Domínio público.', 'foto_descricao' => 'Retrato de Teresinha'];
    }

    private function santoComFoto(string $nome = 'Santa Teresinha'): Conteudo
    {
        $this->post('/admin/santos', $this->dados(['titulo' => $nome, 'foto' => UploadedFile::fake()->image('a.jpg', 900, 1200)]))->assertSessionHasNoErrors();

        return Conteudo::latest('id')->first();
    }

    #[DataProvider('formatos')]
    public function test_foto_vira_webp_menor_com_nome_gerado(string $arquivo): void
    {
        $this->post('/admin/santos', $this->dados(['foto' => UploadedFile::fake()->image($arquivo, 2400, 3000)]))->assertSessionHasNoErrors();

        $foto = Conteudo::sole()->foto;
        $this->assertMatchesRegularExpression('~^fotos/[a-z0-9]{26}\.webp$~', $foto->arquivo);
        [$largura, $altura, $tipo] = getimagesizefromstring(Storage::disk('public')->get($foto->arquivo));
        $this->assertSame([960, 1200, IMAGETYPE_WEBP], [$largura, $altura, $tipo]);
        $this->get('/santos/santa-teresinha')->assertSee($foto->url())->assertSee('alt="Retrato de Teresinha"', false)->assertSee('Céline Martin. Domínio público.');
    }

    public static function formatos(): array
    {
        return ['jpg' => ['../../má foto.jpg'], 'png' => ['foto.png'], 'webp' => ['foto.webp']];
    }

    public function test_foto_pequena_nao_e_esticada_e_foto_deitada_no_celular_fica_em_pe(): void
    {
        $gd = imagecreatetruecolor(300, 200);
        ob_start();
        imagejpeg($gd);
        // Marca de orientação 6 do celular: "gire 90 graus para mostrar".
        $exif = "Exif\0\0MM\0*\0\0\0\x08\0\x01\x01\x12\0\x03\0\0\0\x01\0\x06\0\0\0\0\0\0";
        $jpg = "\xFF\xD8\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr(ob_get_clean(), 2);
        $this->post('/admin/santos', $this->dados(['foto' => UploadedFile::fake()->createWithContent('celular.jpg', $jpg)]))->assertSessionHasNoErrors();

        $webp = Storage::disk('public')->get(Foto::sole()->arquivo);
        $this->assertSame([200, 300], array_slice(getimagesizefromstring($webp), 0, 2));
        $this->assertStringNotContainsString('Exif', $webp);
    }

    #[DataProvider('recusados')]
    public function test_arquivo_que_nao_serve_e_recusado_com_aviso(callable $arquivo, string $aviso): void
    {
        $this->followingRedirects()->from('/admin/santos/novo')->post('/admin/santos', $this->dados(['foto' => $arquivo()]))->assertSee($aviso);

        $this->assertSame([0, 0], [Conteudo::count(), Foto::count()]);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public static function recusados(): array
    {
        // Arquivo de verdade: o de mentira do Laravel deduz o tipo pelo nome, e aqui importa o conteúdo.
        $texto = fn (string $nome, string $conteudo) => function () use ($nome, $conteudo) {
            file_put_contents($caminho = tempnam(sys_get_temp_dir(), 'foto'), $conteudo);

            return new UploadedFile($caminho, $nome, 'image/jpeg', null, true);
        };

        return [
            'pdf' => [$texto('a.pdf', '%PDF-1.4 teste'), 'Envie uma foto JPG, PNG ou WebP.'],
            'php com nome de foto' => [$texto('a.jpg', '<?php echo 1;'), 'Envie uma foto JPG, PNG ou WebP.'],
            'svg' => [$texto('a.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'), 'Envie uma foto JPG, PNG ou WebP.'],
            'gif' => [fn () => UploadedFile::fake()->image('a.gif'), 'Envie uma foto JPG, PNG ou WebP.'],
            'foto quebrada' => [$texto('a.png', "\x89PNG\r\n\x1a\n\0\0\0\rIHDR\0\0\0\x10\0\0\0\x10\x08\x02\0\0\0lixo"), 'Não foi possível abrir esta foto.'],
            'pesada' => [fn () => UploadedFile::fake()->image('a.jpg')->size(8193), 'A foto passa de 8 MB.'],
            'pontos demais' => [$texto('a.png', "\x89PNG\r\n\x1a\n\0\0\0\rIHDR".pack('NN', 20000, 20000)."\x08\x02\0\0\0lixo"), 'A foto é grande demais.'],
        ];
    }

    public function test_foto_exige_credito_e_descricao_ate_no_rascunho(): void
    {
        $foto = ['foto' => UploadedFile::fake()->image('a.jpg'), 'foto_credito' => ' ', 'foto_descricao' => ''];
        $this->post('/admin/santos', $this->dados($foto + ['acao' => 'rascunho']))->assertSessionHasErrors([
            'foto_credito' => 'Informe o crédito e a licença da foto.', 'foto_descricao' => 'Descreva a foto.', 'foto' => 'Escolha a foto de novo.',
        ]);
        $this->assertSame(0, Foto::count());

        // Sem foto, os dois podem ficar em branco.
        $this->post('/admin/santos', $this->dados(['foto_credito' => '', 'foto_descricao' => '']))->assertSessionHasNoErrors();
        $this->assertNull(Conteudo::sole()->foto_id);
    }

    public function test_corrige_o_credito_sem_reenviar_a_foto_e_nao_deixa_apagar_so_o_credito(): void
    {
        $santo = $this->santoComFoto();
        $url = $santo->urlNoPainel();

        $this->put($url, $this->dados(['foto_credito' => 'Outro crédito']))->assertSessionHasNoErrors();
        $this->assertSame(['Outro crédito', 1], [$santo->foto->fresh()->credito, Foto::count()]);
        $this->put($url, $this->dados(['foto_credito' => '']))->assertSessionHasErrors('foto_credito');
    }

    public function test_trocar_ou_tirar_a_foto_apaga_a_antiga(): void
    {
        $santo = $this->santoComFoto();
        $antiga = $santo->foto->arquivo;

        $this->put($santo->urlNoPainel(), $this->dados(['foto' => UploadedFile::fake()->image('b.png')]))->assertSessionHasNoErrors();
        $nova = $santo->fresh()->foto->arquivo;
        $this->assertNotSame($antiga, $nova);
        $this->assertSame([$nova], Storage::disk('public')->allFiles());

        $this->put($santo->urlNoPainel(), $this->dados(['tirar_foto' => '1', 'foto_credito' => '', 'foto_descricao' => '']))->assertSessionHasNoErrors();
        $this->assertSame([null, 0, []], [$santo->fresh()->foto_id, Foto::count(), Storage::disk('public')->allFiles()]);
    }

    public function test_foto_em_uso_por_outro_conteudo_nao_e_apagada(): void
    {
        $santo = $this->santoComFoto();
        $foto = $santo->foto;
        $this->conteudo('santos', 'santos', 'Outro santo', mais: ['foto_id' => $foto->id]);

        $this->put($santo->urlNoPainel(), $this->dados(['foto' => UploadedFile::fake()->image('b.png')]))->assertSessionHasNoErrors();

        $this->assertNotNull($foto->fresh());
        Storage::disk('public')->assertExists($foto->arquivo);
        $this->assertFalse($foto->apagar());
    }

    public function test_previa_mostra_a_foto_nova_sem_guardar_nada(): void
    {
        $santo = $this->santoComFoto();
        $antes = [$santo->foto->arquivo];

        $this->put($santo->urlNoPainel(), $this->dados(['acao' => 'ver', 'foto' => UploadedFile::fake()->image('b.png'), 'foto_credito' => 'Crédito da prévia']))
            ->assertOk()->assertSee('src="data:image/webp;base64,', false)->assertSee('Crédito da prévia');

        $this->assertSame([$antes, 1, $antes[0]], [Storage::disk('public')->allFiles(), Foto::count(), $santo->fresh()->foto->arquivo]);
    }

    public function test_tela_de_fotos_mostra_credito_e_quem_ainda_nao_tem_foto(): void
    {
        $com = $this->santoComFoto();
        $sem = $this->conteudo('santos', 'santos', 'São Carlo Acutis', mais: ['ordem' => 2]);
        $this->conteudo('santos', 'apostolos', 'São Pedro');

        $this->get('/admin/fotos')->assertOk()->assertSeeInOrder(['Santa Teresinha', 'Céline Martin. Domínio público.', 'São Carlo Acutis', 'Falta uma foto autorizada.'])
            ->assertSee($com->urlNoPainel())->assertSee($sem->urlNoPainel())->assertDontSee('São Pedro');
        $this->get('/admin/santos')->assertSee($com->foto->url())->assertSee('class="sem-foto"', false);
    }

    public function test_lista_e_visao_geral_mostram_festa_e_epoca_do_santo(): void
    {
        $this->post('/admin/santos', $this->dados(['epoca' => '1873–1897', 'foto_credito' => '', 'foto_descricao' => '', 'acao' => 'rascunho']))->assertSessionHasNoErrors();
        $this->post('/admin/santos', $this->dados(['titulo' => 'Outra', 'foto_credito' => '', 'foto_descricao' => '', 'acao' => 'rascunho']))->assertSessionHasNoErrors();

        $this->get('/admin/santos')->assertSee('1º de outubro. 1873–1897');
        $this->get('/admin')->assertSee('1º de outubro. 1873–1897');
    }

    public function test_envio_maior_que_o_limite_do_servidor_explica_o_limite(): void
    {
        $this->call('POST', '/admin/santos', server: ['CONTENT_LENGTH' => 500 * 1024 * 1024])->assertStatus(413)->assertSee('Arquivo grande demais')->assertSee('8 MB');
    }

    public function test_so_santo_aceita_foto(): void
    {
        $this->secao('reflexoes', 'reflexoes');
        $this->get('/admin/reflexoes/novo')->assertDontSee('type="file"', false);
        $this->get('/admin/santos/novo')->assertSee('type="file"', false)->assertSee('enctype="multipart/form-data"', false);
    }
}
