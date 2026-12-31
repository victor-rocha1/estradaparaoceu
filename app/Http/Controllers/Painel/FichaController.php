<?php

namespace App\Http\Controllers\Painel;

use App\Enums\Estado;
use App\Http\Controllers\Controller;
use App\Http\Requests\Painel\FichaRequest;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/** Salvar, publicar, despublicar e ver como fica: igual para todo conteúdo. */
abstract class FichaController extends Controller
{
    /**
     * @param  Closure(): void  $gravar  grava os campos e as partes do item
     * @param  Closure(Model): \Illuminate\Contracts\View\View  $pagina  a página do site, para a prévia
     */
    protected function concluir(FichaRequest $request, Model $item, Closure $gravar, Closure $pagina): Response
    {
        if ($request->acao() === 'ver') {
            return $this->previa($item, $gravar, $pagina);
        }

        $jaNoAr = $item->exists && $item->publicado();
        DB::transaction(function () use ($request, $item, $gravar) {
            $gravar();
            match (true) {
                $request->acao() === 'publicar' => $item->publicar($request->input('revisor'), $request->user()),
                $request->acao() === 'rascunho' && $request->boolean('em_revisao') => $item->guardar(Estado::Revisao, $request->input('revisor')),
                default => $item->guardar(Estado::Rascunho, $request->input('revisor')),
            };
        });

        return redirect($item->fresh()->urlNoPainel())->with('recado', match (true) {
            $request->acao() === 'publicar' => $jaNoAr ? 'Salvo no site.' : 'Publicado.',
            $request->acao() === 'tirar' => 'Despublicado. O texto continua aqui.',
            $item->estado === Estado::Revisao => 'Salvo. Está em revisão.',
            default => 'Rascunho salvo.',
        });
    }

    /** Grava, desenha a página do site e desfaz tudo: a prévia é a página de verdade, sem mudar nada. */
    private function previa(Model $item, Closure $gravar, Closure $pagina): Response
    {
        View::share('previa', true);
        DB::beginTransaction();
        try {
            $gravar();
            $item->publicar('Prévia');

            return response($pagina($item->fresh())->render());
        } finally {
            DB::rollBack();
        }
    }
}
