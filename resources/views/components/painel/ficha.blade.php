{{-- O formulário de qualquer conteúdo: ações sempre à vista, campos e revisão. --}}
@props(['item', 'acao', 'arquivos' => false])
@php($noAr = $item->exists && $item->publicado())
@php($faltas = $errors->count())
<form id="ficha" method="post" action="{{ $acao }}" novalidate @if ($arquivos) enctype="multipart/form-data" @endif @if ($faltas) data-mudou data-recado="{{ $faltas === 1 ? 'Confira 1 campo.' : "Confira $faltas campos." }}" @endif>
@csrf
@if ($item->exists) @method('PUT') @endif
@if ($noAr) <button type="submit" name="acao" value="publicar" hidden tabindex="-1"></button> @endif
<div class="faixa"><x-painel.estado :estado="$item->estado" /><div class="acoes">
  @if ($noAr)
    <button class="botao" type="submit" name="acao" value="tirar" data-pergunta="Despublicar?" data-texto="A página sai do site e o texto continua guardado aqui como rascunho." data-sim="Despublicar" data-nao="Manter no site">Despublicar</button>
  @else
    <button class="botao" type="submit" name="acao" value="rascunho">Salvar rascunho</button>
  @endif
  <button class="botao" type="submit" name="acao" value="ver" formtarget="previa-quadro">Ver como fica</button>
  <button class="botao cheio" type="submit" name="acao" value="publicar">{{ $noAr ? 'Salvar no site' : 'Publicar' }}</button></div></div>
<div class="ficha">
{{ $slot }}
<h2>Revisão</h2>
<x-painel.campo nome="revisor" rotulo="Revisado por" :valor="$item->revisor" ajuda="Quem conferiu o texto à luz da fé da Igreja. Obrigatório para publicar. Não aparece no site." maxlength="120" />
@unless ($noAr)
<div class="marcas"><label><input type="checkbox" name="em_revisao" value="1" @checked($errors->any() ? old('em_revisao') : $item->estado === App\Enums\Estado::Revisao)>Está com o revisor</label></div>
@endunless
</div></form>
