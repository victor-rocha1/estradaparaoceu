# Estrada para o Céu

- **Cliente:** projeto do @estradaparao.ceu. Contexto e decisões no cofre: `04 Projetos/Estrada para o Céu/`.
- **Stack:** Laravel 13, PHP 8.3, Blade, MariaDB 12.3, CSS e JavaScript próprios montados pelo Vite. Sem API separada.
- **Histórias de usuário:** no cofre, `Estrada para o Céu - Histórias de usuário.md` e `Estrada para o Céu - Histórias técnicas.md`.
- **Visual:** `prototipo/prototipo.html` manda no site e `prototipo/painel.html` no painel. O Figma acompanha: https://www.figma.com/design/tBixET1ThwYGcjXneahOkc (páginas "Protótipo v2" e "Painel").
- **Andamento:** `docs/ANDAMENTO.md` diz o que foi feito, o que falta e as escolhas tomadas.

## Leitura obrigatória antes de programar
1. `docs/DEVELOPMENT_GUIDELINES.md`: o padrão de desenvolvimento.
2. `ARCHITECTURE.md`: a arquitetura deste projeto. Se divergir do padrão, vale ela.
3. A história de usuário da tarefa e seus critérios de aceitação.

## Comandos
- Preparar a máquina (uma vez): `composer preparar`
- Subir: `composer dev` (banco no Docker e site em http://localhost:8000)
- Testes: `composer test` (precisa do banco no ar)
- Assets: `npm run build`
- Formatar: `composer estilo`

## Regras de visual
- Nunca pôr o nome do site na navbar. "Início" é o primeiro item, e o logotipo também leva ao Início.
- Navbar azul (mochila) e rodapé vermelho (polo), as cores de São Carlo Acutis.
- Rodapé em uma linha só. Terços e Apóstolos ficam no menu.
- Conteúdo de margem a margem: texto corrido em uma coluna só, parágrafos empilhados, sem índice lateral estreito.
- Vida de Jesus é uma estrada horizontal, uma etapa por vez (vertical só até 940px).
- Caixinha "Minhas anotações" só nos capítulos, nunca nos livros.
- Sem barras em forma de "_|".
- Texto nunca menor que 14px; leitura em Lora 19px.
- Não remover algo que já existia sem avisar o Victor.

## Regras de conteúdo e acesso
- O site público só mostra o que está publicado, sempre pelo escopo `publicados()`.
- Texto religioso só é publicado com o nome de quem revisou. Foto só com crédito, licença e descrição.
- Só os textos de Jesus, Maria e Missa vieram do protótipo, como "em revisão". O resto nasce vazio: não inventar texto.
- Texto que depende do Victor fica em `config/textos.php` como `null` e aparece marcado como pendente fora da produção.
- Login só com Google, só em `/admin`. O site público não tem botão nem link de entrada.
- O botão "Editar" do site só aparece para o administrador logado, e o servidor confere a permissão.
- O seletor "Visitante | Admin" do protótipo não existe no sistema.

## Regras de trabalho
- Commits em português, `tipo(escopo): descrição`, só na identidade Git configurada, sem co-autores nem assinatura de IA.
- Commits direto na `main`, por pedido do Victor (31/12/2026). Só entra commit com os testes passando.
- Push da `main` para o GitHub a cada história concluída, autorizado pelo Victor em 31/12/2026. Nunca forçar.
- Deploy só com aprovação do Victor.
- Segredos só no `.env`. O `.env.example` traz só os nomes.

## Critérios de pronto
Critérios de aceitação atendidos, testes passando e telas conferidas com o protótipo em 390, 768 e 1440px, nos temas claro e escuro.

## Deploy
Hostinger, por pacote. Passo a passo no `README.md`. Publicar só com aprovação do Victor.
