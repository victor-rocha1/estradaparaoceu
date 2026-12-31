{{-- Partes que se inclui, remove e reordena (passagens, passos, meditações). O painel.js copia o modelo do fim. --}}
@props(['nome', 'titulo', 'um', 'mais', 'itens', 'view'])
@php($partes = $errors->any() ? (old($nome) ?: [[]]) : ($itens->isEmpty() ? [[]] : $itens->map->toArray()->all()))
<h2>{{ $titulo }}</h2>
@error($nome)<div class="campo erro"><span class="falta">{{ $message }}</span></div>@enderror
<div class="partes" data-partes="{{ $um }}">
  @foreach ($partes as $i => $parte)
    @include('pages.painel.parte', ['base' => "$nome.$i"])
  @endforeach
  <template>@include('pages.painel.parte', ['base' => "$nome.__i__", 'parte' => []])</template>
</div>
<div><button class="botao" type="button" data-mais>{{ $mais }}</button></div>
