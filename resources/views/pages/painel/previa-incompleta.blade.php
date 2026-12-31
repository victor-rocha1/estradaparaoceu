<!DOCTYPE html>
<html lang="pt-BR">
<head>
<x-layout.cabeca-html />
<title>Prévia</title>
@vite(['resources/css/painel.css'])
</head>
<body><main class="mesa"><h1>Ainda não dá para mostrar</h1><ul style="margin-top:16px">@foreach ($faltas as $falta)<li>{{ $falta }}</li>@endforeach</ul></main></body>
</html>
