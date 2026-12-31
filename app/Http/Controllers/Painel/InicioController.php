<?php

namespace App\Http\Controllers\Painel;

use App\Enums\Estado;
use App\Http\Controllers\Controller;
use App\Models\Capitulo;
use App\Models\InicioCartao;
use App\Models\InicioDestaque;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function mostrar(): View
    {
        return view('pages.painel.inicio', [
            'cartoes' => InicioCartao::where('destino', '!=', 'biblia')->orderBy('ordem')->get(),
            'capitulos' => Capitulo::publicados()->with('livro')->get()->sortBy([['livro.ordem', 'asc'], ['numero', 'asc']])
                ->mapWithKeys(fn (Capitulo $c) => [$c->id => $c->nome().': '.$c->titulo]),
            'escolhido' => InicioDestaque::query()->value('capitulo_id'),
        ]);
    }

    /** Vazio volta para o automático. */
    public function destacar(Request $request): JsonResponse|RedirectResponse
    {
        $dados = $request->validate(['capitulo_id' => ['nullable', 'integer', Rule::exists('capitulos', 'id')->where('estado', Estado::Publicado->value)]]);
        InicioDestaque::updateOrCreate(['id' => 1], ['capitulo_id' => $dados['capitulo_id'] ?? null]);

        return $request->expectsJson() ? response()->json(['recado' => 'Destaque salvo.']) : redirect()->route('painel.inicio')->with('recado', 'Destaque salvo.');
    }
}
