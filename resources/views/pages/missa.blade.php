@php
    $partesNoAr = $partes->filter(fn ($p) => $p->conteudos->isNotEmpty());
    $assuntosNoAr = $assuntos->filter(fn ($s) => $s->conteudos->isNotEmpty());
    $numero = 0;
@endphp
<x-layout.site titulo="Missa" :descricao="$partesNoAr->isEmpty() ? null : config('textos.missa.abertura')" :editar="route('painel.conteudos', 'missa')">
<div class="area pagina">
@if ($partesNoAr->isEmpty() && $assuntosNoAr->isEmpty())
  <div class="abertura"><h1 tabindex="-1">Missa</h1></div><x-site.em-breve />
@else
  <div class="abertura"><h1 tabindex="-1">Missa</h1>@if ($partesNoAr->isNotEmpty())<p class="intro">{{ config('textos.missa.abertura') }}</p>@endif</div>
  <div class="missa"><nav class="indice preso" aria-label="Partes da Missa"><b>Partes da Missa</b>@foreach ($partes as $parte)<button type="button" data-ir="parte-{{ $parte->slug }}">{{ $parte->nome }}</button>@endforeach<button type="button" data-ir="simbolos">Cores e símbolos</button></nav><div>
    @foreach ($partes as $parte)
    <section class="parte" id="parte-{{ $parte->slug }}"><header><h2>{{ $parte->nome }}</h2>@if ($parte->conteudos->isNotEmpty())<p>{{ $parte->texto }}</p><p class="meta">{{ $parte->referencia }}</p>@endif</header>
      @forelse ($parte->conteudos as $item)
      <details class="momento" id="{{ $item->slug }}" @if (++$numero === 1) open @endif><summary><b>{{ $numero }}</b><span class="nome"><h3>{{ $item->titulo }}</h3><span class="previa">{{ $item->texto }}</span></span><span class="postura">{{ $item->momento?->posicao }}</span><span class="mais" aria-hidden="true"></span></summary><div class="corpo"><div><h4>O que acontece</h4><x-ui.paragrafos :texto="$item->texto" /></div>@if ($item->aplicacao)<div><h4>O que significa</h4><x-ui.paragrafos :texto="$item->aplicacao" /></div>@endif
        @if ($item->momento?->sacerdote || $item->momento?->povo)<div class="dialogo">@if ($item->momento->sacerdote)<p><small>Quem preside ou lê</small>{!! nl2br(e($item->momento->sacerdote), false) !!}</p>@endif @if ($item->momento->povo)<p><small>Nós respondemos</small><b>{!! nl2br(e($item->momento->povo), false) !!}</b></p>@endif</div>@endif
      </div></details>
      @empty
      <x-site.em-breve />
      @endforelse
    </section>
    @endforeach
  </div></div>
  <section class="secao" id="simbolos" style="margin-top:32px"><x-site.titulo-secao titulo="Cores, símbolos e gestos" :texto="$assuntosNoAr->isEmpty() ? null : config('textos.missa.simbolos')" />
    @if ($assuntosNoAr->isEmpty())
    <x-site.em-breve />
    @else
    <x-site.filtros rotulo="Filtrar símbolos" :opcoes="['todos' => 'Todos'] + $assuntosNoAr->map->nome->all()" />
    @foreach ([[$assuntosNoAr->where('slug', 'cores'), 4], [$assuntosNoAr->where('slug', '!=', 'cores'), 5]] as [$grupos, $colunas])
    @if ($grupos->isNotEmpty())
    <div class="grade" style="--col:{{ $colunas }};margin-top:20px" data-lista>
      @foreach ($grupos->flatMap->conteudos as $item)
      <a class="carta" data-item="{{ $item->titulo }}" data-marcas="{{ $item->secao->slug }}" href="{{ $item->url() }}" data-janela>@if ($item->secao->slug === 'cores')<span class="cor {{ $item->icone }}"></span>@elseif ($item->icone)<x-ui.icone :nome="$item->icone" class="g" />@endif<h3>{{ $item->titulo }}</h3><p>{{ $item->chamada }}</p></a>
      @endforeach
    </div>
    @endif
    @endforeach
    @endif
  </section>
@endif
</div>
</x-layout.site>
