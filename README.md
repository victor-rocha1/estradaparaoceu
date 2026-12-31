# Estrada para o Céu

Site católico de estudo da Bíblia, com painel para o dono publicar. Laravel 13 com Blade e MariaDB 12.3.

## Rodar no computador

Precisa de PHP 8.3, Composer, Node e Docker.

```bash
docker compose up -d --wait   # sobe o MariaDB na porta 3316
composer preparar             # cria o .env, instala, cria as tabelas e a estrutura inicial
composer dev                  # http://localhost:8000
composer test                 # testes
```

Preencha no `.env`, antes do `composer preparar` ou rodando `php artisan db:seed` depois: `ADMIN_EMAIL` (quem entra no painel), `GOOGLE_CLIENT_ID` e `GOOGLE_CLIENT_SECRET`.

## Onde está cada coisa

- `AGENTS.md`: regras do projeto. `ARCHITECTURE.md`: desenho do sistema. `docs/ANDAMENTO.md`: o que foi feito e o que falta.
- `config/textos.php`: textos fixos do site; `null` é texto pendente.
- `prototipo/`: o protótipo original, referência do visual.
