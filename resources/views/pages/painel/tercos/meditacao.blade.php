<div class="dupla"><x-painel.campo :nome="$base.'.titulo'" rotulo="Título" :valor="$parte['titulo'] ?? null" maxlength="120" /><x-painel.campo :nome="$base.'.referencia'" rotulo="Referência" :valor="$parte['referencia'] ?? null" ajuda="Exemplo: Lucas 2,35" maxlength="80" /></div>
<x-painel.campo :nome="$base.'.texto'" rotulo="Texto" tipo="curto" :valor="$parte['texto'] ?? null" />
