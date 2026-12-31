<div class="dupla"><x-painel.campo nome="titulo" rotulo="Nome da oração" :valor="$item->titulo" maxlength="160" /><x-painel.secao :item="$item" :secoes="$secoes" rotulo="Grupo" /></div>
<x-painel.campo nome="referencia" rotulo="Quando rezar" :valor="$item->referencia" maxlength="190" />
<x-painel.campo nome="texto" rotulo="Oração" tipo="longo" :valor="$item->texto" ajuda="Deixe uma linha em branco entre as estrofes." />
<x-painel.campo nome="aplicacao" rotulo="Entenda a oração" tipo="curto" :valor="$item->aplicacao" />
