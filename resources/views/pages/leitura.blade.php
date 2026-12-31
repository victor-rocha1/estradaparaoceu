@php($categoria = $item->categoria)
@php($lista = route($categoria->value))
<x-layout.site :titulo="$item->titulo" :descricao="$item->chamada ?? $item->texto" :editar="$item->urlNoPainel()">
<div class="area pagina leitura-pagina">
<article class="janela{{ $item->foto ? ' retrato' : '' }}" data-leitura>
  <header><a class="volta" href="{{ $lista }}" data-fechar><x-ui.icone nome="voltar" />Voltar para {{ $categoria->nome() }}</a>@if (empty($previa) && auth()->user()?->podeUsarPainel())<a class="botao cheio editar" href="{{ $item->urlNoPainel() }}"><x-ui.icone nome="pena" />Editar</a>@endif<a class="redondo so-na-janela" href="{{ $lista }}" data-fechar aria-label="Fechar" role="button"><x-ui.icone nome="fechar" /></a></header>
  <div class="rola" tabindex="0">@if ($item->foto)<figure><img src="{{ $item->foto->url() }}" alt="{{ $item->foto->descricao }}" style="object-position:{{ $item->foto->posicao }}"><figcaption>{{ $item->foto->credito }}</figcaption></figure>@endif<div>
    @if ($item->chapeu())<p class="ouro">{{ $item->chapeu() }}</p>@endif
    <h1 id="janela-titulo" tabindex="-1">{{ $item->titulo }}</h1>
    @if ($item->linhaFina())<p class="meta">{{ $item->linhaFina() }}</p>@endif
    @if ($item->citacao)<p class="epigrafe">{{ $item->citacao }}</p>@else<div style="height:20px"></div>@endif
    <div class="corpo-leitura"><x-ui.paragrafos :texto="$item->texto" /></div>
    @if ($item->aplicacao)<div class="vida"><h2>{{ $categoria === App\Enums\Categoria::Oracoes ? 'Entenda a oração' : 'Para a nossa vida' }}</h2><x-ui.paragrafos :texto="$item->aplicacao" /></div>@endif
    @if ($item->link_destino)<p style="margin-top:22px"><a class="botao cheio" href="{{ url($item->link_destino) }}">{{ $item->link_texto }}</a></p>@endif
  </div></div>
  @if ($posicao)
  <footer><span class="meta">{{ $posicao }} de {{ $total }}</span><div class="passar">
    @if ($anterior)<a class="botao" href="{{ $anterior->url() }}" data-janela>Anterior</a>@endif
    @if ($proximo)<a class="botao" href="{{ $proximo->url() }}" data-janela>Próximo</a>@endif
  </div></footer>
  @endif
</article>
</div>
</x-layout.site>
