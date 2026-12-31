@props(['titulo', 'texto' => null])
<div class="titulo-secao{{ $texto ? '' : ' so' }}"><h2>{{ $titulo }}</h2>@if ($texto)<p>{{ $texto }}</p>@endif</div>
