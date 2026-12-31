{{-- Campos que só valem em algumas seções. O painel.js mostra e esconde conforme a seção escolhida. --}}
@props(['secoes'])
<div class="so" data-so="{{ $secoes->pluck('id')->join(' ') }}">{{ $slot }}</div>
