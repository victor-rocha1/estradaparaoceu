{{-- editar: endereço do item no painel. O botão só sai no HTML para o administrador, e nunca na prévia. --}}
@props(['titulo' => null, 'descricao' => null, 'editar' => null])
@php($dono = $editar && empty($previa) && auth()->user()?->podeUsarPainel())
<!DOCTYPE html>
<html lang="pt-BR" id="topo">
<head>
<x-layout.cabeca-html />
<title>{{ $titulo ? $titulo.' · ' : '' }}@estradaparao.ceu</title>
@vite(['resources/css/site.css', 'resources/js/site.js'])
</head>
<body @if ($dono) class="dono" @endif>
<x-desenhos.icones />
<a class="pular" href="#conteudo">Pular para o conteúdo</a>
<x-layout.cabecalho />
<main id="conteudo" tabindex="-1">
{{ $slot }}
</main>
<x-layout.rodape />
<dialog class="janela" id="janela" aria-labelledby="janela-titulo"></dialog>
<div class="so-leitor" id="aviso" role="status"></div>
@if ($dono)
<a class="botao cheio editar" href="{{ $editar }}"><x-ui.icone nome="pena" />Editar</a>
@endif
</body>
</html>
