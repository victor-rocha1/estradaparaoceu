<?php

namespace Tests\Feature;

use App\Enums\Estado;
use App\Models\Capitulo;
use App\Models\Conteudo;
use App\Models\Livro;
use App\Models\Terco;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** HT03: a regra de publicação, igual em todos os modelos. */
class PublicacaoTest extends TestCase
{
    use RefreshDatabase;

    public function test_o_filtro_unico_so_deixa_passar_o_que_esta_publicado(): void
    {
        foreach (Estado::cases() as $i => $estado) {
            $this->livro("Livro $i", estado: $estado);
            $this->capitulo($i + 1, $estado, livro: Livro::first());
            $this->conteudo('jesus', 'quem', "Conteúdo $i", $estado);
            $this->terco("terco-$i", "Terço $i", $estado);
        }

        foreach ([Livro::class, Capitulo::class, Conteudo::class, Terco::class] as $modelo) {
            $this->assertSame([Estado::Publicado], $modelo::publicados()->get()->pluck('estado')->all(), $modelo);
        }
    }

    public function test_o_banco_recusa_publicar_sem_revisor(): void
    {
        $this->expectException(QueryException::class);
        $this->conteudo('jesus', 'quem', 'Sem revisor', Estado::Rascunho)->publicar('  ');
    }

    public function test_estado_e_revisor_nao_entram_por_preenchimento_em_massa(): void
    {
        Model::preventSilentlyDiscardingAttributes(false); // como em produção
        $item = new Conteudo(['titulo' => 'X', 'estado' => 'publicado', 'revisor' => 'Y', 'publicado_por' => 1]);

        $this->assertSame(Estado::Rascunho, $item->estado);
        $this->assertNull($item->revisor);
    }

    public function test_corrigir_o_que_esta_no_ar_nao_muda_a_data_e_publicar_de_novo_muda(): void
    {
        $this->travelTo('2027-01-10 10:00');
        $item = $this->conteudo('jesus', 'quem', 'Data')->fresh();

        $this->travelTo('2027-02-10 10:00');
        $item->publicar('Outro revisor');
        $this->assertSame('2027-01-10', $item->fresh()->publicado_em->toDateString());

        $item->guardar(Estado::Rascunho);
        $this->assertSame('Texto de Data', $item->fresh()->texto);
        $item->publicar('Outro revisor');
        $this->assertSame('2027-02-10', $item->fresh()->publicado_em->toDateString());
    }
}
