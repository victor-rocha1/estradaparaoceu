@php
    $tem = fn ($slug) => (bool) $secoes->get($slug)?->conteudos->isNotEmpty();
    $filtros = array_filter(['todos' => 'Tudo', 'dogmas' => $tem('dogmas') ? 'Dogmas' : null, 'escritura' => $tem('escritura') ? 'Na Escritura' : null, 'titulos' => $tem('titulos') ? 'Títulos' : null, 'terco' => $terco ? 'Santo Terço' : null]);
    $algo = $tem('dogmas') || $tem('escritura') || $tem('titulos');
@endphp
<x-layout.site titulo="Maria" :descricao="$algo ? config('textos.maria.abertura') : null" :editar="route('painel.conteudos', 'maria')">
<div class="area pagina">
@if (! $algo)
  <div class="abertura"><h1 tabindex="-1">Maria</h1></div><x-site.em-breve />
@else
  <div class="com-arte"><div><h1 tabindex="-1">Maria</h1><p class="epigrafe">{{ config('textos.maria.epigrafe') }}</p><p class="ouro">{{ config('textos.maria.referencia') }}</p><p class="intro">{{ config('textos.maria.abertura') }}</p></div><x-desenhos.arte-maria /></div>
  <x-site.filtros rotulo="Filtrar assuntos" :opcoes="$filtros" />
  <section class="secao" data-secao="dogmas" style="margin-top:56px"><x-site.grupo :secao="$secoes->get('dogmas')" colunas="4" /></section>
  <section class="secao" data-secao="escritura">
    @if ($tem('escritura'))
    <x-site.titulo-secao :titulo="$secoes['escritura']->nome" :texto="$secoes['escritura']->texto" /><x-site.estrada :paradas="$secoes['escritura']->conteudos->count()">@foreach ($secoes['escritura']->conteudos as $item)<x-site.parada :item="$item" :acima="$item->marcador" />@endforeach</x-site.estrada>
    @else
    <x-site.grupo :secao="$secoes->get('escritura')" />
    @endif
  </section>
  <section class="secao" data-secao="titulos"><x-site.grupo :secao="$secoes->get('titulos')" /></section>
  <section class="secao" data-secao="terco"><x-site.titulo-secao titulo="O Santo Terço" :texto="$terco ? config('textos.maria.terco') : null" />
    @if ($terco)
    <div class="estudo"><svg class="ic" style="width:clamp(56px,6vw,84px);height:auto;color:var(--dourado)" aria-hidden="true"><use href="#i-terco"/></svg><div><h3>Hoje, {{ now()->translatedFormat('l') }}, rezamos os {{ str($hoje?->nome)->lcfirst() }}</h3><p>O guia completo mostra como rezar, conta por conta, e os mistérios com a passagem e o fruto de cada um.</p></div><a class="botao cheio" href="{{ $terco->url() }}">Rezar o Terço</a></div>
    @else
    <x-site.em-breve />
    @endif
  </section>
  <x-site.citacao-final chave="maria" />
@endif
</div>
</x-layout.site>
