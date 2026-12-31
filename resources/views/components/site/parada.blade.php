{{-- Uma parada da estrada. --}}
@props(['item', 'acima', 'outro' => false])
<li><a class="parada{{ $outro ? ' outro' : '' }}" href="{{ $item->url() }}" data-janela><span class="marco" aria-hidden="true"></span><span class="dito"><span class="ouro">{{ $acima }}</span><h3>{{ $item->titulo }}</h3><p>{{ $item->chamada }}</p></span></a></li>
