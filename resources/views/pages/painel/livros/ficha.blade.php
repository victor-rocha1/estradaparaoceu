<x-layout.painel :titulo="$item->nome" faixa>
<a class="volta" href="{{ route('painel.capitulos', $item->slug) }}"><x-ui.icone nome="voltar" />{{ $item->nome }}</a><h1 tabindex="-1">Livro: {{ $item->nome }}</h1>
<x-painel.ficha :item="$item" :acao="route('painel.livros.salvar', $item->slug)">
  <div class="dupla"><x-painel.campo nome="nome" rotulo="Nome do livro" :valor="$item->nome" maxlength="60" /><x-painel.campo nome="testamento" rotulo="Testamento" :valor="$item->testamento" :opcoes="App\Models\Livro::TESTAMENTOS" /></div>
  <x-painel.campo nome="resumo" rotulo="Resumo do livro" tipo="longo" :valor="$item->resumo" ajuda="Deixe uma linha em branco entre os parágrafos." />
</x-painel.ficha>
</x-layout.painel>
