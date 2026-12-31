@php
    $tem = fn ($slug) => (bool) $secoes->get($slug)?->conteudos->isNotEmpty();
    $vida = $etapas->contains(fn ($e) => $e->conteudos->isNotEmpty());
    $filtros = array_filter(['todos' => 'Tudo', 'quem' => $tem('quem') ? 'Quem é' : null, 'evangelhos' => $vida ? 'A vida de Jesus' : null, 'eusou' => $tem('eusou') ? 'Eu sou' : null, 'parabolas' => $tem('parabolas') ? 'Parábolas' : null]);
    $algo = count($filtros) > 1;
    $primeira = $etapas->first(fn ($e) => $e->conteudos->isNotEmpty());
@endphp
<x-layout.site titulo="Jesus" :descricao="$algo ? config('textos.jesus.abertura') : null" :editar="route('painel.conteudos', 'jesus')">
<div class="area pagina">
@if (! $algo)
  <div class="abertura"><h1 tabindex="-1">Jesus</h1></div><x-site.em-breve />
@else
  <div class="com-arte"><div><h1 tabindex="-1">Jesus</h1><p class="epigrafe">{{ config('textos.jesus.epigrafe') }}</p><p class="ouro">{{ config('textos.jesus.referencia') }}</p><p class="intro">{{ config('textos.jesus.abertura') }}</p></div><x-desenhos.arte-jesus /></div>
  <x-site.filtros rotulo="Filtrar assuntos" :opcoes="$filtros" />
  <section class="secao" data-secao="quem" style="margin-top:56px"><x-site.grupo :secao="$secoes->get('quem')" colunas="4" /></section>
  <section class="secao" data-secao="evangelhos"><x-site.titulo-secao titulo="A vida de Jesus" :texto="$vida ? config('textos.jesus.vida') : null" />
    @if (! $vida)
    <x-site.em-breve />
    @else
    <div class="etapas-nav" role="group" aria-label="Etapas da vida de Jesus">@foreach ($etapas as $etapa)<button type="button" data-etapa="{{ $etapa->slug }}" aria-pressed="{{ $etapa->is($primeira) ? 'true' : 'false' }}"><b>{{ $etapa->nome }}</b><span>{{ $etapa->misterios->nome }}</span></button>@endforeach</div>
    <div class="vida-jesus">
      @foreach ($etapas as $i => $etapa)
      <div class="etapa{{ $etapa->is($primeira) ? ' vista' : '' }}" id="{{ $etapa->slug }}"><h3 class="so-leitor">{{ $etapa->nome }}</h3>
        @if ($etapa->conteudos->isEmpty())
        <div style="padding-top:26px"><x-site.em-breve /></div>
        @else
        <div class="placa"><p>{{ $etapa->texto }}</p><p class="legenda"><span><i class="marco"></i>Mistério do Terço ({{ $etapa->misterios->diasPorExtenso() }})</span>@if ($etapa->conteudos->contains(fn ($c) => ! $c->acontecimento?->misterio))<span class="outro"><i class="marco"></i>Outro acontecimento</span>@endif</p></div>
        <x-site.estrada :paradas="$etapa->conteudos->count()">@foreach ($etapa->conteudos as $item)<x-site.parada :item="$item" :acima="$item->acontecimento?->misterio ? $item->acontecimento->misterio.'º mistério' : $item->referencia" :outro="! $item->acontecimento?->misterio" />@endforeach</x-site.estrada>
        @endif
        <div class="etapa-fim">@if ($i)<button class="botao" type="button" data-etapa="{{ $etapas[$i - 1]->slug }}">Voltar: {{ $etapas[$i - 1]->nome }}</button>@endif @isset ($etapas[$i + 1])<button class="botao proxima" type="button" data-etapa="{{ $etapas[$i + 1]->slug }}">Continuar: {{ $etapas[$i + 1]->nome }}</button>@endisset</div>
      </div>
      @endforeach
    </div>
    @endif
  </section>
  <section class="secao" data-secao="eusou"><x-site.grupo :secao="$secoes->get('eusou')" /></section>
  <section class="secao" data-secao="parabolas"><x-site.grupo :secao="$secoes->get('parabolas')" /></section>
  <x-site.citacao-final chave="jesus" />
@endif
</div>
</x-layout.site>
