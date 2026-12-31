{{-- editar: endereço do item no painel. O botão só sai no HTML para o administrador, e nunca na prévia. --}}
{{-- indexar=false: página de erro ou ainda vazia, que não vai para os buscadores nem para o compartilhamento. --}}
@props(['titulo' => null, 'descricao' => null, 'editar' => null, 'indexar' => true])
@php($resumo = App\Support\Texto::resumir($descricao))
@php($dono = $editar && empty($previa) && auth()->user()?->podeUsarPainel())
<!DOCTYPE html>
<html lang="pt-BR" id="topo">
<head>
<x-layout.cabeca-html />
<title>{{ $titulo ? $titulo.' · ' : '' }}@estradaparao.ceu</title>
@if ($indexar)
@php($secao = App\Support\Navegacao::nome())
@if ($resumo)
<meta name="description" content="{{ $resumo }}">
<meta property="og:description" content="{{ $resumo }}">
@endif
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="{{ $titulo ? 'article' : 'website' }}">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="Estrada para o Céu">
<meta property="og:title" content="{{ $titulo ?? 'Estrada para o Céu' }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ App\Support\ImagemDeCompartilhar::url($titulo ?? 'Estrada para o Céu', $secao === $titulo ? null : $secao) }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
@else
<meta name="robots" content="noindex">
@endif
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
