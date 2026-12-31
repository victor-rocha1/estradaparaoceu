{{-- Um campo com rótulo, ajuda e erro. "nome" usa ponto nas partes: passagens.0.titulo --}}
@props(['nome', 'rotulo', 'valor' => null, 'ajuda' => null, 'tipo' => 'linha', 'opcoes' => null])
@php
    $id = 'c-'.str_replace('.', '-', $nome);
    $partes = explode('.', $nome);
    $html = array_shift($partes).implode('', array_map(fn ($p) => "[$p]", $partes));
    $atual = old($nome, $valor);
    $erro = $errors->first($nome);
    $descrito = trim(($ajuda ? "$id-a" : '').' '.($erro ? "$id-f" : ''));
    $base = $attributes->merge(array_filter(['id' => $id, 'name' => $html, 'aria-describedby' => $descrito, 'aria-invalid' => $erro ? 'true' : null]));
@endphp
<div @class(['campo', 'erro' => $erro])><label for="{{ $id }}">{{ $rotulo }}</label>
@if ($opcoes !== null)
<select {{ $base }}>@foreach ($opcoes as $chave => $texto)<option value="{{ $chave }}" @selected((string) $chave === (string) $atual)>{{ $texto }}</option>@endforeach</select>
@elseif ($tipo === 'curto' || $tipo === 'longo')
<textarea {{ $base->class(['alta' => $tipo === 'longo']) }}>
{{ $atual }}</textarea>
@else
<input {{ $base->merge($tipo === 'numero' ? ['inputmode' => 'numeric'] : []) }} value="{{ $atual }}">
@endif
@if ($ajuda)<small id="{{ $id }}-a">{{ $ajuda }}</small>@endif
@if ($erro)<span class="falta" id="{{ $id }}-f">{{ $erro }}</span>@endif
</div>
