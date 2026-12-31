@props(['cartao'])
<p>@if (filled($cartao->texto)){{ $cartao->texto }}@elseif (! app()->isProduction())<mark class="pendente">Texto pendente: cartão {{ $cartao->titulo }}</mark>@endif</p>
