@props(['paradas'])
<ol class="estrada deitada{{ $paradas < 3 ? ' curta' : '' }}" style="--n:{{ $paradas }}">{{ $slot }}</ol>
