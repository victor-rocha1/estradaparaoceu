@php
    $nomes = ['essenciais' => 'Essenciais', 'tercos' => 'Terços', 'marianas' => 'Marianas', 'dia' => 'Para o dia'];
    $tercosNoAr = $tercos->contains->publicado();
    $filtros = ['todos' => 'Todas'] + array_filter($nomes, fn ($slug) => $slug === 'tercos' ? $tercosNoAr : (bool) $secoes->get($slug)?->conteudos->isNotEmpty(), ARRAY_FILTER_USE_KEY);
@endphp
<x-layout.site titulo="Orações" :descricao="config('textos.oracoes.abertura')" :editar="route('painel.conteudos', 'oracoes')">
<div class="area pagina">
  <div class="abertura"><h1 tabindex="-1">Orações</h1><p class="intro"><x-ui.texto-do-site chave="oracoes.abertura" pendente="abertura da página Orações" /></p></div>
@if (count($filtros) === 1)
  <x-site.em-breve />
@else
  <x-site.filtros rotulo="Filtrar orações" :opcoes="$filtros" />
  @foreach (array_keys($nomes) as $slug)
  <section class="secao" data-secao="{{ $slug }}" @if ($loop->first) style="margin-top:56px" @endif>
    @if ($slug === 'tercos')
    <x-site.titulo-secao titulo="Terços explicados" :texto="$tercosNoAr ? 'Como rezar cada um, conta por conta, com os textos completos.' : null" />
    <div class="grade">@foreach ($tercos as $terco)<x-site.terco-carta :terco="$terco" />@endforeach</div>
    @elseif ($secoes->get($slug)?->conteudos->isNotEmpty())
    <x-site.titulo-secao :titulo="$secoes[$slug]->nome" :texto="$secoes[$slug]->texto" />
    <div class="grade">@foreach ($secoes[$slug]->conteudos as $item)<a class="carta oracao" href="{{ $item->url() }}" data-janela><h3>{{ $item->titulo }}</h3><q>{{ App\Support\Texto::resumir(App\Support\Texto::paragrafos($item->texto)[0] ?? '', 86) }}</q><p class="meta">{{ $item->referencia }}</p></a>@endforeach</div>
    @else
    <x-site.grupo :secao="$secoes->get($slug)" />
    @endif
  </section>
  @endforeach
@endif
</div>
</x-layout.site>
