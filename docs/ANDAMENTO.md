# Andamento

Registro para outra sessão continuar dali. Histórias e critérios: cofre, `04 Projetos/Estrada para o Céu/`.

## Situação

| História | Situação | Commit |
|---|---|---|
| HT01 Visual base | Código e testes prontos; falta comparar as telas com o protótipo | `feat(HT01)` |
| HT02 Banco e estrutura | Pronta | `feat(HT02)` |
| HT03 Proteger painel e publicação | Pronta; a prévia protegida entra com a HU06 | `feat(HT03)` |
| HU05 Entrar no painel | Código e testes prontos; falta comparar as telas | `feat(site)` |
| HU06 Publicar capítulos | Código e testes prontos; falta comparar as telas | `feat(site)` |
| HU01 Estudar a Bíblia | Código e testes prontos; falta comparar as telas | `feat(site)` |
| HU02 Ver o Início | A fazer | |
| HU03 e HU07, parte 1 | Código e testes prontos (já com Santos e Orações, sem foto); falta comparar as telas | `feat(site)` |
| HT05 Endereços e compartilhamento | A fazer; depois, tag `etapa-1` | |
| HT04, HU03 e HU07, parte 2 | A fazer; depois, tag `etapa-2` | |
| HU04, HU08, resto da HU07 | A fazer; depois, tag `etapa-3` | |
| HT06 Preparar a publicação | A fazer, sem publicar | |

## Decisões tomadas durante a construção

- **Coluna a mais:** `terco_passos.conta` não estava no plano do banco. Guarda qual conta do desenho acende em cada passo.
- **Data de publicação:** corrigir um item que já está no ar não muda `publicado_em`; assim o destaque do Início não troca por causa de uma correção. Despublicar e publicar de novo renova a data.
- **Texto dos cartões do Início:** vem de `config/textos.php` a cada seed. A ordem dos cartões é do painel e não é desfeita.
- **Rótulo e referência em Maria:** nos itens de Escritura e Títulos os dois campos vêm trocados em relação aos dogmas. É assim no protótipo e foi mantido.
- **Entrada:** a primeira é pelo e-mail cadastrado e guarda a conta Google; depois vale só a conta. Para trocar de conta, limpe `google_id` desse usuário no banco.
- **Commits na `main`:** pedido do Victor em 31/12/2026, no lugar do branch de desenvolvimento.
- **Pasta:** desde 31/12/2026 o projeto é desenvolvido em `C:/Users/vitor/Desktop/GitHub/estradaparaoceu`, por pedido do Victor.
- **"Novo livro" não existe no painel:** os 73 livros da Bíblia católica já nascem cadastrados. O nome e o testamento podem ser corrigidos em "Editar o livro".
- **Campos a mais que no `painel.html`:** os cartões e a leitura do site precisam deles. Destaque e linha pequena do cartão, linha acima do título, número do mistério, símbolo do apóstolo, cor ou desenho (Missa) e botão no fim da leitura.
- **Prévia:** grava, desenha a página de verdade e desfaz tudo no banco. Nada fica salvo.
- **Endereço do conteúdo:** nasce do título e não muda depois, para os links compartilhados continuarem valendo.
- **Filtros:** só aparecem com dois grupos ou mais publicados.
- **Capítulos não publicados:** a página do livro mostra só os publicados; no protótipo apareciam os 14.

## Depende do Victor

- Textos pendentes em `config/textos.php` (valor `null`): abertura e frase do Início, cartões, aberturas de Bíblia, Santos, Orações e Reflexões, frase do rodapé e descrição do site.
- Criar o `.env` com `composer preparar` e preencher `ADMIN_EMAIL` e as credenciais do Google.
- Revisão religiosa dos textos de Jesus, Maria e Missa, inclusive as aberturas dessas três páginas.
- Domínio, banco da Hostinger e destino da cópia diária.

## Como rodar

`docker compose up -d --wait`, depois `composer dev`. Testes: `composer test`.
