<x-layout.painel titulo="Terços">
<div class="cima"><h1 tabindex="-1">Terços</h1><div class="acoes">@if ($tercos->count() > 1)<button class="botao" type="button" data-ordenar aria-pressed="false">Mudar a ordem</button>@endif<a class="botao cheio" href="{{ route('painel.tercos.novo') }}">Novo terço</a></div></div>
@if ($tercos->isEmpty())
<p class="nada">Nada escrito ainda. A página aparece no site como “em breve”.</p>
@else
<x-painel.filtros :itens="$tercos" onde="Terços" />
<section class="conjunto"><ul class="folha-lista" data-ordem="{{ route('painel.ordem', 'tercos') }}">@foreach ($tercos as $terco)<x-painel.linha :item="$terco" ordena />@endforeach</ul></section>
<x-painel.nada />
@endif
</x-layout.painel>
