<x-layout.painel titulo="Bíblia">
<div class="cima"><h1 tabindex="-1">Bíblia</h1></div>
<x-painel.filtros :itens="$livros" onde="Bíblia" />
@foreach ($grupos as $testamento => $itens)
<section class="conjunto"><h2>{{ App\Models\Livro::TESTAMENTOS[$testamento] }}<small>{{ $itens->count() }}</small></h2><ul class="folha-lista">
  @foreach ($itens as $livro)
    <x-painel.linha :item="$livro" :url="route('painel.capitulos', $livro->slug)" verbo="Abrir" :detalhe="$livro->capitulos_count ? $livro->capitulos_count.($livro->capitulos_count === 1 ? ' capítulo, ' : ' capítulos, ').$livro->publicados_count.($livro->publicados_count === 1 ? ' publicado' : ' publicados') : 'Aparece no site como “em breve”'" />
  @endforeach
</ul></section>
@endforeach
<x-painel.nada />
</x-layout.painel>
