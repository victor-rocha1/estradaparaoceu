{{-- Foto com crédito e descrição. Os dois são obrigatórios quando há foto, e o arquivo some do formulário se algo der erro. --}}
@props(['foto'])
@php($erro = $errors->first('foto'))
<div @class(['campo', 'erro' => $erro])><span class="rot">Foto</span><div class="foto-campo" data-foto><x-painel.foto :$foto descricao="Foto atual" /><div>
<div><label class="botao" for="c-foto">{{ $foto ? 'Trocar a foto' : 'Escolher uma foto' }}</label><input class="so-leitor" type="file" id="c-foto" name="foto" accept="image/jpeg,image/png,image/webp" data-limite="{{ App\Support\FotoEnviada::PESO_MAXIMO_KB * 1024 }}" aria-describedby="c-foto-a{{ $erro ? ' c-foto-f' : '' }}" @if ($erro) aria-invalid="true" @endif></div>
<small id="c-foto-a">JPG, PNG ou WebP, com até 8 MB.</small>
@if ($erro)<span class="falta" id="c-foto-f">{{ $erro }}</span>@endif
<x-painel.campo nome="foto_credito" rotulo="Crédito e licença" :valor="$foto?->credito" ajuda="Quem fez e em que condições pode ser usada. Obrigatório quando há foto." maxlength="255" />
<x-painel.campo nome="foto_descricao" rotulo="O que aparece na foto" :valor="$foto?->descricao" ajuda="Para quem não enxerga a imagem. Obrigatório quando há foto." maxlength="190" />
@if ($foto)<div class="marcas"><label><input type="checkbox" name="tirar_foto" value="1" @checked(old('tirar_foto'))>Tirar a foto</label></div>@endif
</div></div></div>
