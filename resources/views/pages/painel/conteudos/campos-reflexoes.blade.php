<x-painel.secao :item="$item" :secoes="$secoes" />
<x-painel.campo nome="titulo" rotulo="Título" :valor="$item->titulo" maxlength="160" />
<x-painel.campo nome="rotulo" rotulo="Categoria" :valor="$item->rotulo" ajuda="Exemplo: Sagrada Escritura" maxlength="60" list="categorias" />
<datalist id="categorias">@foreach ($rotulos as $rotulo)<option value="{{ $rotulo }}">@endforeach</datalist>
<x-painel.campo nome="chamada" rotulo="Chamada" tipo="curto" :valor="$item->chamada" ajuda="Uma ou duas frases. Aparece na lista de reflexões." maxlength="255" />
<x-painel.campo nome="texto" rotulo="Texto" tipo="longo" :valor="$item->texto" ajuda="Deixe uma linha em branco entre os parágrafos." />
