<div class="dupla" style="--dupla:120px 1fr"><x-painel.campo :nome="$base.'.versiculos'" rotulo="Versículos" :valor="$parte['versiculos'] ?? null" ajuda="Exemplo: 1-11" maxlength="20" /><x-painel.campo :nome="$base.'.titulo'" rotulo="Título" :valor="$parte['titulo'] ?? null" maxlength="160" /></div>
<x-painel.campo :nome="$base.'.resumo'" rotulo="Resumo" tipo="curto" :valor="$parte['resumo'] ?? null" />
<x-painel.campo :nome="$base.'.explicacao'" rotulo="Explicação" tipo="longo" :valor="$parte['explicacao'] ?? null" />
<x-painel.campo :nome="$base.'.catecismo'" rotulo="Trecho do Catecismo" tipo="curto" :valor="$parte['catecismo'] ?? null" ajuda="Opcional. Só para citar o Catecismo, com o número do parágrafo. Exemplo: CIC 302" />
<x-painel.campo :nome="$base.'.complemento'" rotulo="Final da explicação" tipo="curto" :valor="$parte['complemento'] ?? null" ajuda="O que vem depois do trecho do Catecismo." />
