@php($escolhidas = $errors->any() ? (array) old('oracoes', []) : ($item->exists ? $item->oracoes->pluck('id')->all() : []))
<x-layout.painel :titulo="$item->exists ? $item->titulo : 'Novo terço'" faixa>
<a class="volta" href="{{ route('painel.tercos') }}"><x-ui.icone nome="voltar" />Terços</a><h1 tabindex="-1">{{ $item->exists ? $item->titulo : 'Novo terço' }}</h1>
<x-painel.ficha :item="$item" :acao="$item->exists ? route('painel.tercos.salvar', $item->id) : route('painel.tercos.criar')">
  <x-painel.campo nome="titulo" rotulo="Título" :valor="$item->titulo" maxlength="120" />
  <x-painel.campo nome="chamada" rotulo="Chamada" tipo="curto" :valor="$item->chamada" ajuda="Aparece no cartão, na página de Orações." maxlength="255" />
  <x-painel.campo nome="duracao" rotulo="Tamanho e duração" :valor="$item->duracao" ajuda="Exemplo: 5 dezenas, cerca de 20 minutos" maxlength="60" />
  <x-painel.campo nome="introducao" rotulo="Apresentação" tipo="longo" :valor="$item->introducao" ajuda="Deixe uma linha em branco entre os parágrafos." />
  <x-painel.partes nome="passos" titulo="Como rezar" um="Passo" mais="Adicionar passo" :itens="$item->passos" view="pages.painel.tercos.passo" />
  <h2>Dica</h2>
  <x-painel.campo nome="dica_titulo" rotulo="Título da dica" :valor="$item->dica_titulo" ajuda="Exemplo: Quando rezar" maxlength="80" />
  <x-painel.campo nome="dica_texto" rotulo="Texto da dica" tipo="curto" :valor="$item->dica_texto" />
  <x-painel.partes nome="meditacoes" titulo="Meditações" um="Meditação" mais="Adicionar meditação" :itens="$item->meditacoes" view="pages.painel.tercos.meditacao" />
  <h2>Orações usadas</h2>
  @if ($oracoes->isEmpty())<p>Cadastre as orações em <a class="volta" href="{{ route('painel.conteudos', 'oracoes') }}">Orações</a> para escolher aqui.</p>@else
  <div @class(['campo', 'erro' => $errors->has('oracoes.*')]) role="group" aria-label="Orações usadas"><div class="marcas">@foreach ($oracoes as $oracao)<label><input type="checkbox" name="oracoes[]" value="{{ $oracao->id }}" @checked(in_array($oracao->id, $escolhidas))>{{ $oracao->titulo }}</label>@endforeach</div><small>Só as publicadas aparecem no site.</small></div>
  @endif
</x-painel.ficha>
</x-layout.painel>
