<x-layout.site>
<div class="area">
  <section class="heroi"><div>
    <h1 tabindex="-1">@if (filled(config('textos.inicio.frase')) || ! app()->isProduction())<x-ui.texto-do-site chave="inicio.frase" pendente="frase de abertura" />@else {{ '@estradaparao.ceu' }} @endif</h1>
    <p class="ouro" style="font-size:1.125rem"><x-ui.texto-do-site chave="inicio.autor" pendente="autor da frase" /></p>
    <p class="intro"><x-ui.texto-do-site chave="inicio.apresentacao" pendente="apresentação do site" /></p>
    <div class="acoes"><a class="botao cheio" href="{{ url('reflexoes') }}">Minhas reflexões</a><a class="botao" href="{{ url('santos') }}">Conhecer os santos</a></div>
  </div><x-desenhos.simbolo /></section>
</div>
</x-layout.site>
