@props(['estado'])
<span class="estado {{ $estado->value }}"><i aria-hidden="true"></i>{{ $estado->nome() }}</span>
