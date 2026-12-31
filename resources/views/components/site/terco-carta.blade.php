@props(['terco'])
@if ($terco->publicado())
<a class="carta terco-carta" href="{{ $terco->url() }}"><x-ui.icone nome="terco" class="g" /><h3>{{ $terco->titulo }}</h3><p>{{ $terco->chamada }}</p><p class="meta">{{ $terco->duracao }}</p></a>
@else
<div class="carta terco-carta"><x-ui.icone nome="terco" class="g" /><h3>{{ $terco->titulo }}</h3><p class="meta">Em breve</p></div>
@endif
