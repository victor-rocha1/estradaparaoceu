{{-- Filtro por estado e busca, sobre as linhas da página. --}}
@props(['itens', 'onde'])
@php($noAr = $itens->filter->publicado()->count())
<div class="ferramentas"><div class="filtros" role="group" aria-label="Filtrar por estado">
  @foreach ([['', 'Todos', $itens->count()], ['publicado', 'Publicados', $noAr], ['pendente', 'Não publicados', $itens->count() - $noAr]] as [$valor, $nome, $quantos])
    <button class="filtro" type="button" data-filtro="{{ $valor }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $nome }} <small>{{ $quantos }}</small></button>
  @endforeach
</div><label class="busca"><x-ui.icone nome="busca" /><span class="so-leitor">Buscar em {{ $onde }}</span><input type="search" placeholder="Buscar" data-buscar></label></div>
