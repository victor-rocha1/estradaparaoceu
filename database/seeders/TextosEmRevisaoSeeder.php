<?php

namespace Database\Seeders;

use App\Enums\Estado;
use App\Models\Acontecimento;
use App\Models\Conteudo;
use App\Models\MomentoMissa;
use App\Models\Secao;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/** Jesus, Maria e Missa: os textos do protótipo, à espera da revisão religiosa. */
class TextosEmRevisaoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach (['jesus', 'maria', 'missa'] as $categoria) {
                $secoes = Secao::where('categoria', $categoria)->with('misterios')->get()->keyBy('slug');
                foreach (json_decode(file_get_contents(database_path("dados/$categoria.json")), true) as $ordem => $dados) {
                    $this->criar($secoes[$dados['secao']], $dados, $ordem + 1);
                }
            }
        });
    }

    /** @param array<string, mixed> $dados */
    private function criar(Secao $secao, array $dados, int $ordem): void
    {
        if (Conteudo::where('categoria', $dados['categoria'])->where('slug', $dados['slug'])->exists()) {
            return;
        }

        // O seed roda sem a proteção de campos do Laravel: cada tabela recebe só o que é dela.
        $de = fn (Model $model) => Arr::only($dados, $model->getFillable());

        $conteudo = new Conteudo($de(new Conteudo) + ['ordem' => $ordem]);
        $conteudo->secao()->associate($secao);
        $conteudo->guardar(Estado::Revisao);

        if ($secao->etapa()) {
            $conteudo->acontecimento()->create($de(new Acontecimento));
        }
        if ($secao->parteDaMissa()) {
            $conteudo->momento()->create($de(new MomentoMissa));
        }
    }
}
