@php($total = $grupos->flatten()->count())
<x-layout.site titulo="Bíblia" :descricao="config('textos.biblia.abertura')" :editar="route('painel.livros')">
<div class="area pagina">
  <div class="abertura"><h1 tabindex="-1">Bíblia</h1><p class="intro"><x-ui.texto-do-site chave="biblia.abertura" pendente="abertura da página Bíblia" /></p></div>
  <div class="barra"><x-site.filtros rotulo="Filtrar livros" :opcoes="['todos' => ['Todos', $total], 'at' => ['Antigo Testamento', $grupos->get('AT', collect())->count()], 'nt' => ['Novo Testamento', $grupos->get('NT', collect())->count()]]" /><x-site.busca rotulo="Buscar livro" /></div>
  @foreach ($grupos as $testamento => $livros)
  @php($prontos = $livros->where('publicados_count', '>', 0)->count())
  <section class="secao" data-secao="{{ strtolower($testamento) }}" style="margin-top:{{ $loop->first ? 44 : 56 }}px"><x-site.titulo-secao :titulo="App\Models\Livro::TESTAMENTOS[$testamento]" :texto="match (true) { $prontos === 0 => null, $prontos === 1 => '1 livro com estudo publicado', default => $prontos.' livros com estudos publicados' }" /><div class="livros">
    @foreach ($livros as $livro)
      @if ($livro->publicados_count)
      <a class="livro lido" data-item="{{ $livro->nome }}" href="{{ $livro->url() }}"><span><h3>{{ $livro->nome }}</h3><span class="meta" style="font-family:var(--sans)">{{ $livro->publicados_count === 1 ? 'Leitura disponível: capítulo ' : 'Leituras disponíveis: capítulos ' }}{{ $livro->capitulos->pluck('numero')->join(', ', ' e ') }}</span></span></a>
      @else
      <div class="livro espera" data-item="{{ $livro->nome }}">{{ $livro->nome }}<span class="meta">Em breve</span></div>
      @endif
    @endforeach
  </div></section>
  @endforeach
  <x-site.nada-encontrado />
</div>
</x-layout.site>
