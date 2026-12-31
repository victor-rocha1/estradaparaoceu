@php($atual = App\Support\Navegacao::atual())
<header class="cabeca"><div class="area">
  <a class="marca" href="{{ url('/') }}" aria-label="Página inicial"><svg aria-hidden="true"><use href="#i-logo"/></svg></a>
  <nav aria-label="Principal" style="display:contents"><ul class="menu" id="menu">
    @foreach (App\Support\Navegacao::menu() as $i => $item)
      @isset($item['filhos'])
        @php($aqui = in_array($atual, array_column($item['filhos'], 'caminho'), true))
        <li class="grupo-menu"><button class="topo{{ $aqui ? ' aqui' : '' }}" type="button" aria-expanded="false" aria-controls="g{{ $i }}">{{ $item['nome'] }}<svg class="seta" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m1.5 3.2 3.5 3.6 3.5-3.6"/></svg></button>
          <div class="gaveta" id="g{{ $i }}">
            @foreach ($item['filhos'] as $filho)
              <a href="{{ url($filho['caminho']) }}" @if ($filho['caminho'] === $atual) aria-current="page" @endif>@if ($filho['icone'] === 'chaves')<x-desenhos.apostolo nome="chaves" class="ic" viewBox="3 3 42 42" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" />@else<x-ui.icone :nome="$filho['icone']" />@endif<b>{{ $filho['nome'] }}</b><span>{{ $filho['texto'] }}</span></a>
            @endforeach
          </div></li>
      @else
        <li><a class="topo{{ $item['caminho'] === $atual ? ' aqui' : '' }}" href="{{ url($item['caminho']) }}" @if ($item['caminho'] === $atual) aria-current="page" @endif>{{ $item['nome'] }}</a></li>
      @endisset
    @endforeach
  </ul></nav>
  <button class="redondo empurra" id="tema" type="button" aria-label="Usar modo escuro"><x-ui.icone nome="lua" class="lua" /><x-ui.icone nome="sol" class="sol" /></button>
  <button class="redondo abrir" id="abrir" type="button" aria-label="Abrir menu" aria-expanded="false" aria-controls="menu"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><path d="M4 8h16M4 16h16"/></svg></button>
</div><div class="progresso" aria-hidden="true"></div></header>
