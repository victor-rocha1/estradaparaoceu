{{-- caminho: nome => endereço. O último é a página atual, sem endereço. --}}
@props(['caminho'])
<nav aria-label="Você está em"><ol class="trilha">
@foreach ($caminho as $nome => $url)
<li>@if ($url)<a href="{{ $url }}">{{ $nome }}</a>@else<span aria-current="page">{{ $nome }}</span>@endif</li>
@endforeach
</ol></nav>
