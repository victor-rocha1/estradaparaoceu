<x-layout.painel titulo="Início">
<div class="cima"><div><h1 tabindex="-1">Início</h1><p>O que aparece na primeira página do site.</p></div></div>
<section class="conjunto" style="margin-top:0"><h2 id="dest">Último estudo adicionado</h2>
<form method="post" action="{{ route('painel.inicio') }}" data-destaque>@csrf @method('PUT')
<x-painel.campo nome="capitulo_id" rotulo="Capítulo em destaque" :valor="$escolhido" :opcoes="['' => 'Automático: o capítulo publicado mais recente'] + $capitulos->all()" />
<noscript><button class="botao" type="submit" style="margin-top:12px">Salvar destaque</button></noscript></form></section>
<section class="conjunto ordenando"><h2>Ordem dos cartões</h2><ul class="folha-lista" data-ordem="{{ route('painel.ordem', 'inicio') }}">
@foreach ($cartoes as $cartao)<li class="lin" data-id="{{ $cartao->id }}"><div class="oq"><strong>{{ $cartao->titulo }}</strong></div><x-painel.mover :nome="$cartao->titulo" /></li>@endforeach
</ul></section>
</x-layout.painel>
