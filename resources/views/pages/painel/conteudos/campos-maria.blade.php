<x-painel.secao :item="$item" :secoes="$secoes" />
<x-painel.campo nome="titulo" rotulo="Título" :valor="$item->titulo" maxlength="160" />
<x-painel.campo nome="referencia" rotulo="Referência" :valor="$item->referencia" ajuda="Passagem, concílio, festa ou número do Catecismo" maxlength="190" />
<x-painel.campo nome="chamada" rotulo="Chamada" tipo="curto" :valor="$item->chamada" ajuda="Uma frase. Aparece no cartão ou na estrada de Maria." maxlength="255" />
@include('pages.painel.conteudos.campos-cartao')
@include('pages.painel.conteudos.campos-leitura')
