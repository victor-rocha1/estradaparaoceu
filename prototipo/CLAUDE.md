# Estrada para o Céu

- **Cliente:** projeto do @estradaparao.ceu. Contexto e decisões no cofre: `04 Projetos/Estrada para o Céu/Estrada para o Céu.md`.
- **Stack:** HTML, CSS e JavaScript puros, sem dependências. `construir.py` junta tudo em `prototipo.html` (site) e `painel.html` (painel do dono, protótipo sem gravação).
- **Figma:** https://www.figma.com/design/tBixET1ThwYGcjXneahOkc (páginas atuais: "Protótipo v2" e "Painel"; "Protótipo" é histórico).

## Estrutura
- `src/conteudo-base.json`: textos aprovados nas rodadas do Figma.
- `src/conteudo.js`: vida de Jesus, Missa, apóstolos, filtros e terços.
- `src/app.js`: rotas por hash, menus, janelas, filtros, estrada e terço.
- `src/estilo.css`: tokens dos temas claro e escuro, componentes e telas menores.
- `src/painel.html`, `painel.css`, `painel.js`: painel. Carrega também `estilo.css`, então confira se o nome de uma classe nova já existe lá.
- `src/icones.svg`, `src/img/`: símbolos e fotos (créditos na página Santos).
- `testes/`: verificações e capturas.

## Regras
- Nunca pôr o nome do site na navbar. "Início" é o primeiro item, e o logotipo também leva ao Início.
- Navbar azul (mochila) e rodapé vermelho (polo), as cores de São Carlo Acutis.
- Rodapé em uma linha só. Terços e Apóstolos ficam no menu.
- Conteúdo de margem a margem: texto corrido em uma coluna só, parágrafos empilhados, sem índice lateral estreito.
- Vida de Jesus é uma estrada horizontal, uma etapa por vez (vertical só até 860px).
- Caixinha "Minhas anotações" só nos capítulos, nunca nos livros.
- Não remover algo que já existia sem avisar o Victor.
- Sem barras em forma de "_|".
- Texto nunca menor que 14px; leitura em Lora 19px.
- Texto religioso novo precisa de revisão antes de publicar.
- Foto nova só com licença conferida e crédito.

- O botão "Editar" do site só aparece para o dono (`?dono` no protótipo; login no site real).
- O seletor "Visitante | Admin" (`seletorTeste`) existe só no protótipo. Não levar para o site final.
- O painel só publica com revisor informado e, se houver foto, com crédito.

## Critérios de pronto
`construir.py` rodado, todos os grupos de `testes/testar.py` e `testes/testar_painel.py` sem falha e telas conferidas em 390, 768 e 1440px, nos dois temas.

## Deploy
Ainda não definido. Publicar só com aprovação do Victor.
