{{-- Página de erro. No painel, a volta é para o painel. --}}
@props(['titulo', 'texto'])
@if (request()->is('admin', 'admin/*'))
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<x-layout.cabeca-html />
<meta name="robots" content="noindex">
<title>{{ $titulo }} · Painel</title>
@vite(['resources/css/painel.css'])
</head>
<body>
<x-desenhos.icones />
<main class="entrada"><div><svg class="logo" viewBox="0 0 160 180" aria-hidden="true"><use href="#i-logo"/></svg><h1 tabindex="-1">{{ $titulo }}</h1><p>{{ $texto }}</p>
  <a class="botao cheio" href="{{ url('/admin') }}">Voltar ao painel</a></div></main>
</body>
</html>
@else
<x-layout.site :titulo="$titulo" :indexar="false">
<div class="area pagina"><div class="abertura"><h1 tabindex="-1">{{ $titulo }}</h1><p class="intro">{{ $texto }}</p></div>
<p><a class="botao cheio" href="{{ url('/') }}">Voltar ao Início</a></p></div>
</x-layout.site>
@endif
