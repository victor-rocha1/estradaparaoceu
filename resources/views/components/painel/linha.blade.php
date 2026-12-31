{{-- Uma linha de lista. O nome é o link; a linha toda é clicável. --}}
@props(['item', 'detalhe' => null, 'url' => null, 'verbo' => 'Editar', 'ordena' => false])
@php($nome = $item->nomeNoPainel())
@php($detalhe ??= $item->detalheNoPainel())
<li class="lin" data-id="{{ $item->id }}" data-busca="{{ $nome }} {{ $detalhe }}" data-estado="{{ $item->estado->value }}">{{ $slot }}<div class="oq"><a href="{{ $url ?? $item->urlNoPainel() }}">{{ $nome }}</a>@if (filled($detalhe))<span>{{ $detalhe }}</span>@endif</div><x-painel.estado :estado="$item->estado" /><span class="ed" aria-hidden="true">{{ $verbo }}</span>@if ($item->publicado() && $item->url())<a class="ver" href="{{ $item->url() }}" aria-label="Ver {{ $nome }} no site">Ver</a>@endif @if ($ordena)<x-painel.mover :nome="$nome" />@endif</li>
