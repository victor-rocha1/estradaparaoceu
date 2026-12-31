@php($livro = $capitulo->livro)
<x-layout.site :titulo="$capitulo->nome().': '.$capitulo->titulo" :descricao="$capitulo->resumo" :editar="$capitulo->urlNoPainel()">
<article class="area pagina" data-progresso>
  <x-site.trilha :caminho="['Bíblia' => route('biblia'), App\Models\Livro::TESTAMENTOS[$livro->testamento] => route('biblia', ['f' => strtolower($livro->testamento)]), $livro->nome => $livro->url(), 'Cap. '.$capitulo->numero => null]" />
  <header class="cap-topo"><span class="cap-num" aria-hidden="true">{{ $capitulo->numero }}</span><h1 tabindex="-1"><span class="so-leitor">{{ $livro->nome }}, capítulo {{ $capitulo->numero }}: </span>{{ $capitulo->titulo }}</h1>@if (filled($capitulo->resumo))<div class="leitura"><h2>Resumo do capítulo</h2><x-ui.paragrafos :texto="$capitulo->resumo" /></div>@endif</header>
  @foreach ($capitulo->passagens as $passagem)
  <section class="passagem" id="p{{ $loop->iteration }}"><header>@if (filled($passagem->versiculos))<span class="versos"><span class="so-leitor">Versículos </span>{{ $passagem->versiculos }}</span>@endif<h2>{{ $passagem->titulo }}</h2></header><div class="bloco">
    @if (filled($passagem->resumo))<div class="apoio"><h3>Resumo</h3><x-ui.paragrafos :texto="$passagem->resumo" /></div>@endif
    @if (filled($passagem->explicacao) || filled($passagem->catecismo) || filled($passagem->complemento))<div class="explica leitura"><h3>Explicação</h3><x-ui.paragrafos :texto="$passagem->explicacao" /><x-ui.paragrafos :texto="$passagem->catecismo" classe="cic" /><x-ui.paragrafos :texto="$passagem->complemento" /></div>@endif
  </div></section>
  @endforeach
  <div class="rodapage">@if ($anterior)<a class="botao" href="{{ $anterior->url() }}">Capítulo {{ $anterior->numero }}</a>@endif @if ($proximo)<a class="botao" href="{{ $proximo->url() }}">Capítulo {{ $proximo->numero }}</a>@endif<a class="botao cheio" href="{{ $livro->url() }}">Voltar para {{ $livro->nome }}</a></div>
</article>
</x-layout.site>
