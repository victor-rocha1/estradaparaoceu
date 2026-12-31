@php($santos = $secoes->get('santos')?->conteudos ?? collect())
@php($apostolos = $secoes->get('apostolos')?->conteudos ?? collect())
@php($comFoto = $todos->filter->foto)
<x-layout.site titulo="Santos" :descricao="config('textos.santos.abertura')" :editar="route('painel.conteudos', 'santos')">
<div class="area pagina">
  <div class="abertura"><h1 tabindex="-1">Santos</h1><p class="intro"><x-ui.texto-do-site chave="santos.abertura" pendente="abertura da página Santos" /></p></div>
@if ($todos->isEmpty())
  <x-site.em-breve />
@else
  <h2 class="so-leitor">Todos os santos</h2><div class="barra"><x-site.filtros rotulo="Filtrar santos" :opcoes="$filtros" /><x-site.busca rotulo="Buscar santo" /></div>
  @if ($santos->isNotEmpty())
  <section class="secao" data-lista style="margin-top:44px"><div class="testemunhas">
    @foreach ($santos as $santo)
    <a class="carta santo" data-item="{{ $santo->titulo }} {{ $santo->marcas->pluck('nome')->join(' ') }}" data-marcas="{{ $santo->marcas->pluck('slug')->join(' ') }}" href="{{ $santo->url() }}" data-janela><figure>@if ($santo->foto)<img src="{{ $santo->foto->url() }}" alt="{{ $santo->foto->descricao }}" style="object-position:{{ $santo->foto->posicao }}" loading="lazy">@else<x-ui.icone nome="ostensorio" />@endif</figure><div><p class="ouro">{{ $santo->santo?->festa }}</p><h3>{{ $santo->titulo }}</h3>@if ($santo->santo?->epoca)<p class="meta" style="margin:0;padding:0">{{ $santo->santo->epoca }}</p>@endif @if ($santo->citacao)<q>{{ $santo->citacao }}</q>@endif @if ($santo->marcas->isNotEmpty())<p class="meta">{{ $santo->marcas->pluck('nome')->join(', ') }}</p>@endif</div></a>
    @endforeach
  </div></section>
  @endif
  <section class="secao" @if ($apostolos->isNotEmpty()) data-lista @endif><x-site.titulo-secao titulo="Apóstolos" :texto="$apostolos->isEmpty() ? null : $secoes['apostolos']->texto" />
    @if ($apostolos->isEmpty())
    <x-site.em-breve />
    @else
    <div class="apostolos">
      @foreach ($apostolos as $santo)
      <a class="carta apostolo" data-item="{{ $santo->titulo }} Apóstolos {{ $santo->marcas->pluck('nome')->join(' ') }}" data-marcas="{{ $santo->marcas->pluck('slug')->prepend('apostolos')->join(' ') }}" href="{{ $santo->url() }}" data-janela><x-desenhos.apostolo :nome="$santo->icone ?: 'livro'" /><div><h3>{{ $santo->titulo }}</h3><p>{{ $santo->santo?->epoca }}</p><p class="ouro">{{ $santo->santo?->festa }}</p></div></a>
      @endforeach
    </div>
    @endif
  </section>
  <x-site.nada-encontrado />
  @if ($comFoto->isNotEmpty())<p class="meta creditos">Imagens: {{ $comFoto->map(fn ($s) => $s->titulo.', '.$s->foto->credito)->join(' ') }}</p>@endif
@endif
</div>
</x-layout.site>
