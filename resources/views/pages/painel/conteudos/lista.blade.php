@php($itens = $secoes->flatMap->conteudos)
<x-layout.painel :titulo="$categoria->nome()">
<div class="cima"><h1 tabindex="-1">{{ $categoria->nome() }}</h1><div class="acoes">@if ($itens->count() > 1)<button class="botao" type="button" data-ordenar aria-pressed="false">Mudar a ordem</button>@endif<a class="botao cheio" href="{{ route('painel.conteudos.novo', $categoria) }}">{{ $categoria->novo() }}</a></div></div>
@if ($itens->isEmpty())
<p class="nada">Nada escrito ainda. A página aparece no site como “em breve”.</p>
@else
<x-painel.filtros :itens="$itens" :onde="$categoria->nome()" />
@foreach ($secoes->filter(fn ($s) => $s->conteudos->isNotEmpty()) as $secao)
<section class="conjunto" data-secao="{{ $secao->id }}">@if ($secoes->count() > 1)<h2>{{ $secao->nome }}<small>{{ $secao->conteudos->count() }}</small></h2>@endif<ul class="folha-lista" data-ordem="{{ route('painel.ordem', $secao->id) }}">@foreach ($secao->conteudos as $item)<x-painel.linha :item="$item" ordena>@if ($categoria === App\Enums\Categoria::Santos)<x-painel.foto :foto="$item->foto" />@endif</x-painel.linha>@endforeach</ul></section>
@endforeach
<x-painel.nada />
@endif
</x-layout.painel>
