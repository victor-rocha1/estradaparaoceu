{{-- Um grupo de cartões com o título da seção. Vazio, avisa que vem por aí. --}}
@props(['secao', 'colunas' => null])
@php($vazio = ! $secao || $secao->conteudos->isEmpty())
@if ($secao)<x-site.titulo-secao :titulo="$secao->nome" :texto="$vazio ? null : $secao->texto" />@endif
@if ($vazio)
<x-site.em-breve />
@else
<div class="grade" @if ($colunas) style="--col:{{ $colunas }}" @endif>@foreach ($secao->conteudos as $item)<x-site.carta :item="$item" />@endforeach</div>
@endif
