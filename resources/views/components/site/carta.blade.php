{{-- Cartão que abre uma leitura. --}}
@props(['item'])
<a class="carta" href="{{ $item->url() }}" data-janela>@if ($item->marcador)<span class="num">{{ $item->marcador }}</span>@endif<h3>{{ $item->titulo }}</h3><p>{{ $item->chamada }}</p>@if ($item->rodape)<p class="meta">{{ $item->rodape }}</p>@endif</a>
