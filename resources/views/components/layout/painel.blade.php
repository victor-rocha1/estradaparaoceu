{{-- A casca do painel: menu lateral, conteúdo, janelas de prévia e pergunta, e o aviso de "Salvo". --}}
@props(['titulo', 'faixa' => false])
@php($aqui = request()->segment(2) ?? '')
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<x-layout.cabeca-html />
<meta name="robots" content="noindex">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $titulo }} · Painel</title>
@vite(['resources/css/painel.css', 'resources/js/painel.js'])
</head>
<body>
<x-desenhos.icones />
<a class="pular" href="#mesa">Pular para o conteúdo</a>
<div class="barra-cel"><span><span class="marca"><svg viewBox="0 0 160 180" aria-hidden="true"><use href="#i-logo"/></svg></span>Painel</span><button class="redondo" type="button" data-menu aria-label="Abrir menu" aria-expanded="false" aria-controls="lado"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><path d="M4 8h16M4 16h16"/></svg></button></div>
<div class="painel">
  <nav class="lado" id="lado" aria-label="Painel"><div class="topo-lado"><span class="marca"><svg viewBox="0 0 160 180" aria-hidden="true"><use href="#i-logo"/></svg></span><b>Painel</b></div>
    @foreach (App\Support\Navegacao::painel() as $grupo => $itens)
      @if ($grupo) <h2>{{ $grupo }}</h2> @endif
      <ul>
        @foreach ($itens as [$caminho, $nome, $icone])
          <li><a href="{{ url(rtrim("admin/$caminho", '/')) }}" @if ($caminho === $aqui) aria-current="page" @endif><x-ui.icone :nome="$icone" />{{ $nome }}</a></li>
        @endforeach
        @if ($loop->last) <li><a href="{{ url('/') }}"><x-ui.icone nome="voltar" />Ver o site</a></li> @endif
      </ul>
    @endforeach
    <form method="post" action="{{ route('painel.sair') }}" style="margin-top:auto">@csrf<button class="sair" type="submit"><x-ui.icone nome="fechar" />Sair</button></form>
  </nav>
  <main {{ $attributes->class(['mesa', 'com-faixa' => $faixa]) }} id="mesa" tabindex="-1">
{{ $slot }}
  </main>
</div>
<dialog class="previa" id="previa" aria-label="Prévia da página"></dialog>
<dialog class="pergunta" id="pergunta" aria-labelledby="pergunta-t"></dialog>
<div class="recado" id="recado" role="status" @if (session('recado')) data-recado="{{ session('recado') }}" @endif></div>
</body>
</html>
