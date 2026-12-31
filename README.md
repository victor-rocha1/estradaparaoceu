# Estrada para o Céu

Portal católico de estudos do [@estradaparao.ceu](https://instagram.com/estradaparao.ceu), inspirado em São Carlo Acutis. Reúne Bíblia, vida de Jesus, Maria, Santos, Orações, Missa e Reflexões.

## Tecnologias

PHP 8.3+, Laravel, Blade, MariaDB 12.3, Vite e login com Google (Laravel Socialite).

## Conteúdo

- Bíblia, Reflexões, Santos, Orações e Terços começam vazios e são preenchidos pelo painel.
- Jesus, Maria e Missa começam com textos em revisão, fora do ar até a revisão religiosa.
- O site publica resumos e explicações próprios, não o texto integral da Bíblia, por causa dos direitos das traduções.

## Rodar no computador

Precisa de PHP 8.3, Composer, Node e Docker.

```bash
composer preparar             # instala tudo e cria o .env com uma chave nova
composer dev                  # sobe o banco, cria as tabelas e abre http://localhost:8000
composer test                 # testes
```

Depois do `composer preparar`, preencha no `.env`: `ADMIN_EMAIL` (quem entra no painel), `GOOGLE_CLIENT_ID` e `GOOGLE_CLIENT_SECRET`.

## Onde está cada coisa

- `AGENTS.md`: regras do projeto. `ARCHITECTURE.md`: desenho do sistema. `docs/ANDAMENTO.md`: o que foi feito e o que falta.
- `config/textos.php`: textos fixos do site; `null` é texto pendente.
- `prototipo/`: o protótipo original, referência do visual.

## Direitos

© Estrada para o Céu. Todos os direitos reservados. As fotos têm crédito e licença próprios.
