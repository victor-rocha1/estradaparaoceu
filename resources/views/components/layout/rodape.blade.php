<footer class="rodape" id="rodape"><svg class="folhas" viewBox="0 0 1440 96" preserveAspectRatio="none" aria-hidden="true"><path class="folha" d="M0 40C260-6 560-2 720 62 880-2 1180-6 1440 40"/><path class="folha" d="M0 51C260 5 560 9 720 73 880 9 1180 5 1440 51"/><path class="capa" d="M0 62C260 16 560 20 720 84 880 20 1180 16 1440 62V97H0Z"/></svg>
  <a class="fita" href="#topo" aria-label="Voltar ao topo da página" data-topo><x-ui.icone nome="voltar" /></a>
  <div class="area pe"><div class="pe-marca"><svg viewBox="0 0 160 180" aria-hidden="true"><use href="#i-logo"/></svg><p><span class="epigrafe"><x-ui.texto-do-site chave="rodape.frase" pendente="frase do rodapé" /></span><span><x-ui.texto-do-site chave="rodape.autor" pendente="autor da frase" /></span></p></div>
  <nav aria-label="Mapa do site"><ul>
    @foreach (['biblia' => 'Bíblia', 'jesus' => 'Jesus', 'maria' => 'Maria', 'santos' => 'Santos', 'oracoes' => 'Orações', 'missa' => 'Missa', 'reflexoes' => 'Reflexões'] as $caminho => $nome)
      <li><a href="{{ url($caminho) }}">{{ $nome }}</a></li>
    @endforeach
  </ul></nav>
  <a class="pe-insta" href="https://www.instagram.com/estradaparao.ceu" target="_blank" rel="noopener"><x-ui.icone nome="instagram" />@estradaparao.ceu<span class="so-leitor"> no Instagram, abre em nova aba</span></a></div></footer>
