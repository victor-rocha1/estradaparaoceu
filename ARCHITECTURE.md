# Arquitetura: Estrada para o Céu

## Visão geral
Portal católico de estudos. O visitante lê sem conta. O administrador escreve, confere e publica pelo painel em `/admin`, sem mexer em código. O Laravel lê o MariaDB e entrega a página pronta em Blade.

## Módulos
| Módulo | Responsabilidade | Rotas |
|---|---|---|
| Site | Páginas públicas, só com o que está publicado | `routes/web.php` |
| Painel | Entrada com o Google, cadastro, prévia, publicação, ordem e fotos | `routes/admin.php`, tudo em `/admin` |

## Dados
Migrations em `database/migrations`, a partir do plano "Estrada para o Céu - Banco de dados", no cofre. O banco também recusa o que quebra as regras: publicar sem revisor, capítulo repetido, foto sem crédito, apagar livro com capítulos.

## Integrações
| Serviço | Para quê | Variáveis de ambiente (só os nomes) |
|---|---|---|
| Google (Socialite) | Entrada no painel | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |

## Diferenças em relação ao padrão
| Diferença | Motivo |
|---|---|
| CSS próprio, sem Tailwind | O protótipo aprovado já tem o CSS completo, com temas claro e escuro. Refazer em Tailwind só traria risco de divergência |
| JavaScript em módulos, sem Alpine | O comportamento do protótipo já existe em JavaScript puro |
| A referência visual é o protótipo HTML, não o Figma | Decisão de 30/12/2026. O Figma acompanha o HTML |
| Nomes de tabelas, models e rotas em português | Plano do banco aprovado |
