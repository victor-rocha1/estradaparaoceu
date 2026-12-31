{{-- Texto fixo de config/textos.php. Enquanto o Victor não escreve, mostra a marca de pendente (fora da produção). --}}
@props(['chave', 'pendente'])
@if (filled(config("textos.$chave")))
{{ config("textos.$chave") }}
@elseif (! app()->isProduction())
<mark class="pendente">Texto pendente: {{ $pendente }}</mark>
@endif
