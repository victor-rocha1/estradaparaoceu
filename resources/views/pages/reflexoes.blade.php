@php($categorias = $reflexoes->pluck('rotulo')->filter()->unique()->mapWithKeys(fn ($r) => [str($r)->slug()->toString() => $r]))
<x-layout.site titulo="Reflexões" :descricao="config('textos.reflexoes.abertura')" :editar="route('painel.conteudos', 'reflexoes')">
<div class="area pagina">
  <div class="abertura"><h1 tabindex="-1">Reflexões</h1><p class="intro"><x-ui.texto-do-site chave="reflexoes.abertura" pendente="abertura da página Reflexões" /></p></div>
@if ($reflexoes->isEmpty())
  <x-site.em-breve />
@else
  <x-site.filtros rotulo="Filtrar reflexões" :opcoes="['todos' => 'Todas'] + $categorias->all()" />
  <h2 class="so-leitor">Todas as reflexões</h2><div class="notas" style="margin-top:36px" data-lista>@foreach ($reflexoes as $item)<a class="carta nota" data-item="{{ $item->titulo }}" data-marcas="{{ str($item->rotulo)->slug() }}" href="{{ $item->url() }}" data-janela><p class="ouro">{{ $item->rotulo }}</p><h3>{{ $item->titulo }}</h3><p>{{ $item->chamada }}</p></a>@endforeach</div>
@endif
</div>
</x-layout.site>
