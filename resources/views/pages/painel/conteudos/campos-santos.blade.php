@php($escolhidas = $errors->any() ? (array) old('marcas', []) : ($item->exists ? $item->marcas->pluck('id')->all() : []))
<div class="dupla"><x-painel.campo nome="titulo" rotulo="Nome" :valor="$item->titulo" maxlength="160" /><x-painel.secao :item="$item" :secoes="$secoes" /></div>
<div class="dupla"><x-painel.campo nome="festa" rotulo="Dia da festa" :valor="$item->santo?->festa" ajuda="Exemplo: 1º de outubro" maxlength="60" /><x-painel.campo nome="epoca" rotulo="Quando viveu ou quem era" :valor="$item->santo?->epoca" maxlength="80" /></div>
<x-painel.so :secoes="$secoes->where('slug', 'apostolos')"><x-painel.campo nome="icone" rotulo="Símbolo do apóstolo" :valor="$item->icone" :opcoes="['' => 'Nenhum'] + ['chaves' => 'Chaves', 'cruzx' => 'Cruz em X', 'concha' => 'Concha', 'aguia' => 'Águia', 'paes' => 'Pães', 'faca' => 'Faca', 'lanca' => 'Lança', 'livro' => 'Livro', 'bastao' => 'Bastão', 'medalha' => 'Medalha', 'serra' => 'Serra', 'sorte' => 'Dado', 'espada' => 'Espada']" /></x-painel.so>
<x-painel.campo-foto :foto="$item->foto" />
@if ($marcas->isNotEmpty())
<div class="campo" role="group" aria-label="Aparece nos filtros"><span class="rot">Aparece nos filtros</span><div class="marcas">@foreach ($marcas as $marca)<label><input type="checkbox" name="marcas[]" value="{{ $marca->id }}" @checked(in_array($marca->id, $escolhidas))>{{ $marca->nome }}</label>@endforeach</div></div>
@endif
@include('pages.painel.conteudos.campos-leitura', ['rotuloTexto' => 'História'])
