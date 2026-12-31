<x-layout.painel titulo="Visão geral">
<div class="cima"><div><h1 tabindex="-1">Olá, {{ str(auth()->user()->name)->before(' ') }}</h1></div></div>
</x-layout.painel>
