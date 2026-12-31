<x-layout.painel titulo="Visão geral">
<div class="cima"><div><h1 tabindex="-1">Olá, {{ str(auth()->user()->name)->before(' ') }}</h1></div><div class="acoes"><a class="botao cheio" href="{{ route('painel.livros') }}">Novo capítulo</a><a class="botao" href="{{ route('painel.conteudos.novo', 'reflexoes') }}">Nova reflexão</a></div></div>
@if ($avisoDaCopia)<p class="alerta" role="alert">{{ $avisoDaCopia }}</p>@endif
<section class="conjunto"><h2>Para terminar</h2>
  @forelse ($pendentes as $grupo)
    <ul class="folha-lista" @if (! $loop->first) style="margin-top:22px" @endif>@foreach ($grupo['itens']->take($porGrupo) as $item)<x-painel.linha :item="$item" />@endforeach</ul>
    @if ($grupo['itens']->count() > $porGrupo)<p style="margin-top:12px"><a class="volta" href="{{ $grupo['url'] }}">Ver os {{ $grupo['itens']->count() }} de {{ $grupo['nome'] }}</a></p>@endif
  @empty
    <p class="nada">Nada pendente. Tudo o que você escreveu está no ar.</p>
  @endforelse
</section>
<section class="conjunto"><h2>No ar</h2>
  @if ($noAr->isEmpty())<p class="nada">Nada publicado ainda.</p>@else<ul class="folha-lista">@foreach ($noAr as $item)<x-painel.linha :item="$item" />@endforeach</ul>@endif
</section>
</x-layout.painel>
