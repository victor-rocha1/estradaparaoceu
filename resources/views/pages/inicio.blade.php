<x-layout.site :descricao="config('textos.descricao')" :editar="url('/admin/inicio')">
<div class="area">
  <section class="heroi"><div>
    <h1 tabindex="-1">@if (filled(config('textos.inicio.frase')) || ! app()->isProduction())<x-ui.texto-do-site chave="inicio.frase" pendente="frase de abertura" />@else {{ '@estradaparao.ceu' }} @endif</h1>
    <p class="ouro" style="font-size:1.125rem"><x-ui.texto-do-site chave="inicio.autor" pendente="autor da frase" /></p>
    <p class="intro"><x-ui.texto-do-site chave="inicio.apresentacao" pendente="apresentação do site" /></p>
    <div class="acoes"><a class="botao cheio" href="{{ url('reflexoes') }}">Minhas reflexões</a><a class="botao" href="{{ url('santos') }}">Conhecer os santos</a></div>
  </div><x-desenhos.simbolo /></section>
  <section class="secao" style="margin-top:clamp(40px,4vw,64px)"><x-site.titulo-secao titulo="O que você vai encontrar por aqui" /><div class="pilares">
    @if ($biblia)
    <a class="carta larga" href="{{ url($biblia->destino) }}"><div><h3>{{ $biblia->titulo }}</h3><x-site.texto-do-cartao :cartao="$biblia" /></div><svg viewBox="0 0 54 24" aria-hidden="true"><use href="#i-estrada"/></svg></a>
    @endif
    @foreach ($cartoes as $cartao)
    <a class="carta{{ $loop->remaining < 2 ? ' meia' : '' }}" href="{{ url($cartao->destino) }}"><x-ui.icone :nome="$cartao->icone" class="g" /><h3>{{ $cartao->titulo }}</h3><x-site.texto-do-cartao :cartao="$cartao" /></a>
    @endforeach
  </div></section>
  @if ($destaque)
  <section class="secao"><x-site.titulo-secao titulo="Último estudo adicionado" /><div class="estudo"><span class="num" aria-hidden="true">{{ $destaque->numero }}</span><div><h3>{{ $destaque->nome() }}: {{ $destaque->titulo }}</h3><p>{{ App\Support\Texto::resumir($destaque->resumo, 180) }}</p></div><a class="botao cheio" href="{{ $destaque->url() }}">Ler o capítulo</a></div></section>
  @endif
</div>
</x-layout.site>
