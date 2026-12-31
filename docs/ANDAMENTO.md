# Andamento

Registro para outra sessão continuar dali. Histórias e critérios: cofre, `04 Projetos/Estrada para o Céu/`.

## Situação

| História | Situação | Commit |
|---|---|---|
| HT01 Visual base | Pronta, telas conferidas | `feat(HT01)` |
| HT02 Banco e estrutura | Pronta | `feat(HT02)` |
| HT03 Proteger painel e publicação | Pronta | `feat(HT03)` |
| HU05 Entrar no painel | Pronta, telas conferidas | `feat(site)` |
| HU06 Publicar capítulos | Pronta, telas conferidas | `feat(site)` |
| HU01 Estudar a Bíblia | Pronta, telas conferidas | `feat(site)` |
| HU02 Ver o Início | Pronta, telas conferidas | `feat(HU02)` |
| HU03 e HU07, parte 1 | Pronta, telas conferidas (já com Santos e Orações, sem foto) | `feat(site)` |
| HT05 Endereços e compartilhamento | Pronta; tag `etapa-1` | `feat(HT05)` |
| HT04, HU03 e HU07, parte 2 | Prontas, telas conferidas; tag `etapa-2` | `feat(HT04)` |
| HU04 Rezar o terço e resto da HU07 | Prontas, telas conferidas | `feat(HU04)` |
| HU08 Ordem e destaque | Pronta, telas conferidas; tag `etapa-3` | `feat(HU08)` |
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
- **Filtros:** só aparecem com dois grupos ou mais publicados. Marca de um santo só não vira filtro.
- **Leitura:** da lista, abre na janela do protótipo; pelo link direto, a mesma folha aparece como página.
- **Capítulos não publicados:** a página do livro mostra só os publicados; no protótipo apareciam os 14.
- **Fotos:** até 8 MB e 30 megapixels, viram WebP de até 1200px, sem os dados do aparelho. Trocar ou tirar a foto apaga a antiga, se ninguém mais a usa. O campo "O que aparece na foto" e a opção "Tirar a foto" não estão no `painel.html`: a história pede a descrição, e sem a opção uma foto não teria como sair do ar.
- **Terços:** o painel tem a mais a duração, a conta que acende no desenho, a dica, as meditações e as orações usadas, que a página do protótipo mostra. "Novo terço" usa o desenho de cinco dezenas.
- **Ordem dos cartões:** no `painel.html` esse bloco sai com o título colado por um choque de estilos; aqui segue o visual das outras listas.
- **Imagem de compartilhar:** desenhada na hora com o título da página, em `/compartilhar.jpg`. O endereço é assinado, para ninguém gerar imagem do site com outro texto.
- **Descrição pendente:** enquanto `textos.descricao` e as aberturas forem `null`, a página sai sem descrição, em vez de uma inventada.

## Comparação das telas

Feita em 390, 768 e 1440px, claro e escuro, com um banco só para isso (`tests/Visual/PrototipoSeeder.php`, que recusa qualquer banco que não seja o `estrada_visual`). Sem rolagem lateral. Diferenças que ficaram, todas de conteúdo:

- Bíblia, no site e no painel: 73 livros em vez de 8.
- Livro: todos os capítulos listados estão publicados, então todos têm "Ler o capítulo".
- Início: o destaque mostra o começo do texto do próprio estudo.
- Santos: os créditos das fotos vêm do cadastro de cada foto.

## Depende do Victor

- Textos pendentes em `config/textos.php` (valor `null`): abertura e frase do Início, cartões, aberturas de Bíblia, Santos, Orações e Reflexões, frase do rodapé e descrição do site.
- Criar o `.env` com `composer preparar` e preencher `ADMIN_EMAIL` e as credenciais do Google.
- Revisão religiosa dos textos de Jesus, Maria e Missa, inclusive as aberturas dessas três páginas.
- Domínio, banco da Hostinger e destino da cópia diária.

## Como rodar

`docker compose up -d --wait`, depois `composer dev`. Testes: `composer test`.
