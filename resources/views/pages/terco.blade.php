{{-- Também é a prévia do painel. A conta que acende em cada passo está em terco_passos.conta. --}}
@php($sete = $terco->slug === 'sete-dores')
<x-layout.site :titulo="$terco->titulo" :descricao="$terco->chamada ?? $terco->introducao" :editar="$terco->urlNoPainel()">
<div class="area pagina">
  <x-site.trilha :caminho="['Orações' => route('oracoes'), 'Terços' => route('oracoes').'?f=tercos', $terco->titulo => null]" />
  <div style="height:14px"></div>
  <div class="abertura"><h1 tabindex="-1">{{ $terco->titulo }}</h1>@foreach (App\Support\Texto::paragrafos($terco->introducao) as $paragrafo)<p class="intro">{{ $paragrafo }}</p>@endforeach</div>
  <section><x-site.titulo-secao titulo="Como rezar, conta por conta" texto="Toque em um passo para ver no terço onde ele acontece." /><div class="rezar"><div class="preso">@if ($sete)<x-desenhos.terco-sete />@else<x-desenhos.terco-cinco />@endif</div><ol class="passos">
    @foreach ($terco->passos as $passo)
    @php($partes = App\Support\Texto::paragrafos($passo->faz))
    <li><button class="passo" type="button" data-conta="{{ $passo->conta }}" aria-pressed="false"><b>{{ $loop->iteration }}</b><strong>{{ $passo->quando }}</strong><span>{{ $partes[0] ?? '' }}</span>@if (count($partes) > 1)<em>{{ implode(' ', array_slice($partes, 1)) }}</em>@endif</button></li>
    @endforeach
  </ol></div></section>
  @if ($terco->dica_titulo || $terco->dica_texto)<aside class="dica secao"><x-ui.icone nome="lampada" /><h3>{{ $terco->dica_titulo }}</h3><p>{{ $terco->dica_texto }}</p></aside>@endif
  @if ($terco->slug === 'santo-terco')
  <section class="secao">
    @if ($grupos->isEmpty())
    <x-site.titulo-secao titulo="Os vinte mistérios" /><x-site.em-breve />
    @else
    <x-site.titulo-secao titulo="Os vinte mistérios" texto="A cada dia da semana corresponde um grupo de cinco mistérios. O fruto é a graça que pedimos ao meditar cada um." />
    <div class="misterios">
      @foreach ($grupos as $grupo)
      @php($hoje = $grupo->misterios->rezadoHoje())
      <details class="grupo{{ $hoje ? ' hoje' : '' }}" data-hoje="{{ $hoje ? 'true' : 'false' }}" open><summary>@if ($hoje)<span class="selo">Hoje</span>@endif<h3>{{ $grupo->misterios->nome }}</h3><p class="ouro">{{ $grupo->misterios->diasPorExtenso() }}</p></summary>
        @foreach ($grupo->conteudos as $item)
        <a href="{{ $item->url() }}" data-janela><b>{{ $item->acontecimento->misterio }}º</b><span><strong>{{ $item->titulo }}</strong><span class="meta">{{ $item->referencia }}</span><p>{{ $item->chamada }}</p>@if ($item->acontecimento->fruto)<span class="ouro">Fruto: {{ $item->acontecimento->fruto }}</span>@endif</span></a>
        @endforeach
      </details>
      @endforeach
    </div>
    @endif
  </section>
  @endif
  @if ($terco->meditacoes->isNotEmpty())
  <section class="secao">
    @if ($sete)
    <x-site.titulo-secao titulo="As sete dores de Maria" texto="Uma para cada grupo de sete Ave-Marias." />
    <ol class="grade" style="--col:4">@foreach ($terco->meditacoes as $item)<li class="carta"><span class="num">{{ $loop->iteration }}ª</span><h3>{{ $item->titulo }}</h3><p>{{ $item->texto }}</p>@if ($item->referencia)<p class="meta">{{ $item->referencia }}</p>@endif</li>@endforeach</ol>
    @else
    <x-site.titulo-secao :titulo="$terco->slug === 'misericordia' ? 'O que estamos pedindo' : 'Para meditar'" />
    <div class="grade">@foreach ($terco->meditacoes as $item)<div class="carta"><h3>{{ $item->titulo }}</h3><p>{{ $item->texto }}</p>@if ($item->referencia)<p class="meta">{{ $item->referencia }}</p>@endif</div>@endforeach</div>
    @endif
  </section>
  @endif
  @if ($oracoes->isNotEmpty())
  <section class="secao"><x-site.titulo-secao titulo="Orações usadas neste terço" /><div class="atalhos">@foreach ($oracoes as $oracao)<a class="botao" href="{{ $oracao->url() }}" data-janela>{{ $oracao->titulo }}</a>@endforeach</div></section>
  @endif
</div>
</x-layout.site>
