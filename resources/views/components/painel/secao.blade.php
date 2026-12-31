{{-- A seção em que o item aparece. Com uma seção só, não há o que escolher. --}}
@props(['item', 'secoes', 'rotulo' => 'Seção da página'])
@if ($secoes->count() === 1)
<input type="hidden" name="secao_id" value="{{ $secoes[0]->id }}">
@else
<x-painel.campo nome="secao_id" :rotulo="$rotulo" :valor="$item->secao_id" :opcoes="$secoes->mapWithKeys(fn ($s) => [$s->id => $s->etapa() ? 'Vida de Jesus: '.$s->nome : $s->nome])" data-secao />
@endif
