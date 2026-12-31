<x-layout.painel :titulo="$item->exists ? $item->nome() : 'Novo capítulo'" faixa>
<a class="volta" href="{{ route('painel.capitulos', $livro->slug) }}"><x-ui.icone nome="voltar" />{{ $livro->nome }}</a><h1 tabindex="-1">{{ $item->exists ? $item->nome() : 'Novo capítulo' }}</h1>
<x-painel.ficha :item="$item" :acao="$item->exists ? route('painel.capitulos.salvar', [$livro->slug, $item->numero]) : route('painel.capitulos.criar', $livro->slug)">
  <x-painel.campo nome="livro_id" rotulo="Livro" :valor="$livro->id" :opcoes="$livros" />
  <div class="dupla" style="--dupla:120px 1fr"><x-painel.campo nome="numero" rotulo="Número" tipo="numero" :valor="$item->numero" /><x-painel.campo nome="titulo" rotulo="Título" :valor="$item->titulo" maxlength="160" /></div>
  <x-painel.campo nome="resumo" rotulo="Resumo do capítulo" tipo="longo" :valor="$item->resumo" ajuda="Deixe uma linha em branco entre os parágrafos." />
  <x-painel.partes nome="passagens" titulo="Passagens" um="Passagem" mais="Adicionar passagem" :itens="$item->passagens" view="pages.painel.capitulos.passagem" />
</x-painel.ficha>
</x-layout.painel>
