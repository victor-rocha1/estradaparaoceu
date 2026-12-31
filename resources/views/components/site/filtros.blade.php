{{-- opcoes: valor => nome, ou valor => [nome, quantidade]. A primeira é "todos". Com um grupo só, filtrar não serve para nada. --}}
@props(['opcoes', 'rotulo'])
@if (count($opcoes) > 2)
<div class="filtros" role="group" aria-label="{{ $rotulo }}">
@foreach ($opcoes as $valor => $opcao)
@php([$nome, $quantos] = (array) $opcao + [1 => null])
<button class="filtro" type="button" data-filtro="{{ $valor }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $nome }}@if ($quantos !== null) <small>{{ $quantos }}</small>@endif</button>
@endforeach
</div>
@endif
