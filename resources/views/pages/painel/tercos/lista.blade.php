<x-layout.painel titulo="Terços">
<div class="cima"><h1 tabindex="-1">Terços</h1><div class="acoes"><a class="botao cheio" href="{{ route('painel.tercos.novo') }}">Novo terço</a></div></div>
@if ($tercos->isEmpty())
<p class="nada">Nada escrito ainda. A página aparece no site como “em breve”.</p>
@else
<x-painel.filtros :itens="$tercos" onde="Terços" />
<section class="conjunto"><ul class="folha-lista">@foreach ($tercos as $terco)<x-painel.linha :item="$terco" />@endforeach</ul></section>
<x-painel.nada />
@endif
</x-layout.painel>
