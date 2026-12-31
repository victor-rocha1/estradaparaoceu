<?php

namespace App\Http\Controllers\Painel;

use App\Enums\Categoria;
use App\Http\Controllers\Controller;
use App\Models\Conteudo;
use Illuminate\View\View;

class FotoController extends Controller
{
    /** Quem tem foto e os santos que ainda não têm. Os apóstolos usam o símbolo desenhado. */
    public function __invoke(): View
    {
        $itens = Conteudo::with(['foto', 'secao'])->where('categoria', Categoria::Santos)->orderBy('secao_id')->orderBy('ordem')->orderBy('id')->get()
            ->filter(fn (Conteudo $c) => $c->foto || $c->secao->slug !== 'apostolos');

        return view('pages.painel.fotos', ['itens' => $itens]);
    }
}
