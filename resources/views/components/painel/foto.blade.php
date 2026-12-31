@props(['foto', 'descricao' => ''])
@if ($foto)<img src="{{ $foto->url() }}" alt="{{ $descricao }}" style="object-position:{{ $foto->posicao }}" loading="lazy">@else<span class="sem-foto"><x-ui.icone nome="santo" /></span>@endif
