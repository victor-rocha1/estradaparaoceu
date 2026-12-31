@props(['titulo' => null])
<!DOCTYPE html>
<html lang="pt-BR" id="topo">
<head>
<x-layout.cabeca-html />
<title>{{ $titulo ? $titulo.' · ' : '' }}@estradaparao.ceu</title>
@vite(['resources/css/site.css', 'resources/js/site.js'])
</head>
<body>
<x-desenhos.icones />
<a class="pular" href="#conteudo">Pular para o conteúdo</a>
<x-layout.cabecalho />
<main id="conteudo" tabindex="-1">
{{ $slot }}
</main>
<x-layout.rodape />
<dialog class="janela" id="janela" aria-labelledby="janela-titulo"></dialog>
<div class="so-leitor" id="aviso" role="status"></div>
</body>
</html>
