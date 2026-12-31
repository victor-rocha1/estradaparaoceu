<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Conteudo;
use App\Models\InicioCartao;
use App\Models\Secao;
use App\Models\Terco;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Grava a ordem de uma lista: os cartões do Início, os terços ou os itens de uma seção. */
class OrdemController extends Controller
{
    public function __invoke(Request $request, string $lista): JsonResponse
    {
        $itens = match ($lista) {
            'inicio' => InicioCartao::where('destino', '!=', 'biblia'),
            'tercos' => Terco::query(),
            default => Conteudo::where('secao_id', Secao::findOrFail($lista)->id),
        };
        $atuais = $itens->clone()->orderBy('ordem')->orderBy('id')->pluck('id')->all();
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer', 'distinct', Rule::in($atuais)]])['ids'];

        // O que foi criado depois de a tela abrir continua no fim. Direto no banco: ordenar não muda a data do item.
        $ordem = array_unique([...array_map(intval(...), $ids), ...$atuais]);
        DB::transaction(function () use ($itens, $ordem) {
            foreach (array_values($ordem) as $i => $id) {
                $itens->clone()->toBase()->where('id', $id)->update(['ordem' => $i + 1]);
            }
        });

        return response()->json(['recado' => 'Ordem salva.']);
    }
}
