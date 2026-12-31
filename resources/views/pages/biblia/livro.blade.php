@php($resumo = $livro->publicado() ? $livro->resumo : null)
<x-layout.site :titulo="$livro->nome" :descricao="$resumo" :editar="$livro->urlNoPainel()">
<div class="area pagina">
  <x-site.trilha :caminho="['Bíblia' => route('biblia'), App\Models\Livro::TESTAMENTOS[$livro->testamento] => route('biblia', ['f' => strtolower($livro->testamento)]), $livro->nome => null]" />
  <h1 class="livro-nome" tabindex="-1">{{ $livro->nome }}</h1>
  @if (filled($resumo))
  <section class="bloco"><div class="apoio"><h2>Resumo do livro</h2><x-ui.paragrafos :texto="$resumo" /></div></section>
  @endif
  <section class="secao"><x-site.titulo-secao titulo="Capítulos" />
    @if ($capitulos->isEmpty())
    <x-site.em-breve />
    @else
    <ol class="caps" style="--sobra4:{{ 4 - ($capitulos->count() - 1) % 4 }};--sobra2:{{ 2 - ($capitulos->count() - 1) % 2 }}">
      @foreach ($capitulos as $capitulo)
      <li><a class="carta pronto" href="{{ $capitulo->url() }}"><h3><b>{{ $capitulo->numero }}</b> <span>{{ $capitulo->titulo }}</span></h3><p class="cap-pe"><span class="feito"><i><x-ui.icone nome="check" /></i>Minhas anotações</span><span class="ouro">Ler o capítulo</span></p></a></li>
      @endforeach
    </ol>
    @endif
  </section>
</div>
</x-layout.site>
