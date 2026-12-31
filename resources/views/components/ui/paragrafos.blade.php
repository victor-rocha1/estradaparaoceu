{{-- Texto guardado sem HTML: linha em branco separa parágrafos, quebra simples continua no mesmo parágrafo. --}}
@props(['texto', 'classe' => null])
@foreach (App\Support\Texto::paragrafos($texto) as $paragrafo)
<p{!! $classe ? ' class="'.e($classe).'"' : '' !!}>{!! nl2br(e($paragrafo), false) !!}</p>
@endforeach
