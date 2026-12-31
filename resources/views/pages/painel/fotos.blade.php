<x-layout.painel titulo="Fotos">
<div class="cima"><div><h1 tabindex="-1">Fotos</h1><p>Toda foto leva o crédito de quem fez. Para trocar uma, abra o santo.</p></div></div>
@if ($itens->isEmpty())
<p class="nada">Nenhum santo cadastrado ainda. A foto é escolhida na página de cada santo.</p>
@else
<div class="galeria">
@foreach ($itens as $item)
<figure><x-painel.foto :foto="$item->foto" :descricao="$item->foto?->descricao" /><figcaption><a href="{{ $item->urlNoPainel() }}">{{ $item->titulo }}</a>{{ $item->foto?->credito ?? 'Falta uma foto autorizada.' }}</figcaption></figure>
@endforeach
</div>
@endif
</x-layout.painel>
