@php($etapas = $secoes->filter->etapa())
<x-painel.secao :item="$item" :secoes="$secoes" />
<x-painel.campo nome="titulo" rotulo="Título" :valor="$item->titulo" maxlength="160" />
<x-painel.campo nome="referencia" rotulo="Referência" :valor="$item->referencia" ajuda="Passagem, concílio ou número do Catecismo" maxlength="190" />
<x-painel.campo nome="chamada" rotulo="Chamada" tipo="curto" :valor="$item->chamada" ajuda="Uma frase. Aparece no cartão ou na estrada da vida de Jesus." maxlength="255" />
<x-painel.so :secoes="$etapas"><div class="dupla"><x-painel.campo nome="misterio" rotulo="Número do mistério" tipo="numero" :valor="$item->acontecimento?->misterio" ajuda="De 1 a 5, só nos acontecimentos rezados no Terço." /><x-painel.campo nome="fruto" rotulo="Fruto do mistério" :valor="$item->acontecimento?->fruto" ajuda="Só nos acontecimentos rezados no Terço." maxlength="60" /></div></x-painel.so>
<x-painel.so :secoes="$secoes->reject->etapa()">@include('pages.painel.conteudos.campos-cartao')</x-painel.so>
@include('pages.painel.conteudos.campos-leitura')
@include('pages.painel.conteudos.campos-link')
