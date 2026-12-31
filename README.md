# Estrada para o Céu (@estradaparao.ceu)

Protótipo funcional do portal católico de estudos: Bíblia, Jesus, Maria, Santos, Orações, Missa e Reflexões.

## Abrir
Abra `prototipo.html` no navegador. O painel do dono é o `painel.html`: a entrada com o Google é simulada e nada fica gravado depois de recarregar. O seletor "Visitante | Admin", na parte de baixo da tela, troca entre os dois. São arquivos únicos; só as fontes (Lora e Inter) vêm da internet.

## Editar
1. Altere os arquivos em `src/`.
2. Rode `python construir.py` para gerar `prototipo.html` e `painel.html` de novo. Não edite os dois à mão.

## Testar
Requer Python com Playwright. Os grupos podem rodar em terminais paralelos.

    python testes/testar.py estrutura:360,390,768
    python testes/testar.py estrutura:1024,1440,1920
    python testes/testar.py contraste
    python testes/testar.py navegacao interacao
    python testes/testar.py movimento
    python testes/testar_painel.py telas
    python testes/testar_painel.py uso

`testes/ver.py` e `testes/ver_painel.py` fotografam telas, e `testes/comparar.py` monta a comparação de cores da navbar e do rodapé.
