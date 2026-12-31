<x-layout.painel :titulo="$item->exists ? $item->titulo : $categoria->novo()" faixa>
<a class="volta" href="{{ route('painel.conteudos', $categoria) }}"><x-ui.icone nome="voltar" />{{ $categoria->nome() }}</a><h1 tabindex="-1">{{ $item->exists ? $item->titulo : $categoria->novo() }}</h1>
<x-painel.ficha :item="$item" :acao="$item->exists ? route('painel.conteudos.salvar', [$categoria, $item->id]) : route('painel.conteudos.criar', $categoria)" :arquivos="$categoria === App\Enums\Categoria::Santos">
@include('pages.painel.conteudos.campos-'.$categoria->value)
</x-painel.ficha>
</x-layout.painel>
