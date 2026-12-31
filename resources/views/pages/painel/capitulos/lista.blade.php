<x-layout.painel :titulo="$livro->nome">
<a class="volta" href="{{ route('painel.livros') }}"><x-ui.icone nome="voltar" />Bíblia</a>
<div class="cima"><h1 tabindex="-1">{{ $livro->nome }}</h1><div class="acoes"><a class="botao" href="{{ route('painel.livros.editar', $livro->slug) }}">Editar o livro</a><a class="botao cheio" href="{{ route('painel.capitulos.novo', $livro->slug) }}">Novo capítulo</a></div></div>
@if ($capitulos->isEmpty())
<p class="nada">Nenhum capítulo ainda. O livro aparece no site como “em breve”.</p>
@else
<x-painel.filtros :itens="$capitulos" :onde="$livro->nome" />
<section class="conjunto"><ul class="folha-lista">@foreach ($capitulos as $capitulo)<x-painel.linha :item="$capitulo" />@endforeach</ul></section>
<x-painel.nada />
@endif
</x-layout.painel>
