<x-painel.campo nome="citacao" rotulo="Citação de abertura" :valor="$item->citacao" ajuda="Com a referência. Exemplo: (Jo 6,35)" maxlength="500" />
<x-painel.campo nome="texto" :rotulo="$rotuloTexto ?? 'Texto'" tipo="longo" :valor="$item->texto" ajuda="Deixe uma linha em branco entre os parágrafos." />
<x-painel.campo nome="aplicacao" rotulo="Para a nossa vida" tipo="curto" :valor="$item->aplicacao" />
