<?php

namespace App\Http\Requests\Painel;

use App\Enums\Categoria;
use App\Models\Secao;
use App\Support\FotoEnviada;
use Closure;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class ConteudoRequest extends FichaRequest
{
    private ?Secao $secao = null;

    private ?string $foto = null;

    public function categoria(): Categoria
    {
        return $this->route('categoria');
    }

    public function secao(): ?Secao
    {
        return $this->secao ??= Secao::with('misterios')->where('categoria', $this->categoria())->find($this->input('secao_id'));
    }

    protected function prepareForValidation(): void
    {
        $conteudo = $this->route('conteudo');
        abort_if($conteudo && $conteudo->categoria !== $this->categoria(), 404);
        parent::prepareForValidation();
    }

    /** A foto enviada, já conferida e convertida. */
    public function foto(): ?string
    {
        return $this->foto;
    }

    private function conferirFoto(string $campo, UploadedFile $arquivo, Closure $recusar): void
    {
        if (! FotoEnviada::cabe($arquivo->getPathname())) {
            $recusar('A foto é grande demais. Use uma com até 30 megapixels.');
        } elseif (! $this->foto = FotoEnviada::converter($arquivo->getPathname())) {
            $recusar('Não foi possível abrir esta foto. Escolha outra.');
        }
    }

    protected function failedValidation(Validator $validator): void
    {
        // O navegador não guarda o arquivo escolhido quando a página volta com erro.
        if ($this->files->has('foto') && ! $validator->errors()->has('foto')) {
            $validator->errors()->add('foto', 'Escolha a foto de novo.');
        }

        parent::failedValidation($validator);
    }

    protected function campos(): array
    {
        $publicar = $this->aoPublicar();
        $comFoto = $this->files->has('foto') || ($this->route('conteudo')?->foto_id && ! $this->boolean('tirar_foto')) ? 'required' : 'nullable';
        $curto = fn (int $max, string $regra = 'nullable') => [$regra, 'string', "max:$max"];

        return [
            'secao_id' => ['required', Rule::exists('secoes', 'id')->where('categoria', $this->categoria()->value)],
            'titulo' => $curto(160, 'required'),
            'texto' => $curto(60000, $publicar),
            'citacao' => $curto(500),
            'aplicacao' => ['nullable', 'string', self::LONGO],
        ] + match ($this->categoria()) {
            Categoria::Jesus, Categoria::Maria => [
                'chamada' => $curto(255, $publicar),
                'rotulo' => $curto(60),
                'referencia' => $curto(190),
                'marcador' => $curto(40),
                'rodape' => $curto(190),
                'misterio' => ['nullable', 'integer', 'between:1,5'],
                'fruto' => $curto(60),
                // Só endereços do próprio site.
                'link_destino' => ['nullable', 'string', 'max:120', 'regex:~^/(?!/)[\w\-/?=&#%.]*$~', 'required_with:link_texto'],
                'link_texto' => $curto(80, 'required_with:link_destino'),
            ],
            Categoria::Santos => [
                'festa' => $curto(60, $publicar),
                'epoca' => $curto(80),
                'icone' => $curto(20),
                'foto' => ['bail', 'nullable', 'file', 'max:'.FotoEnviada::PESO_MAXIMO_KB, 'mimes:jpg,png,webp', $this->conferirFoto(...)],
                'foto_credito' => $curto(255, $comFoto),
                'foto_descricao' => $curto(190, $comFoto),
                'tirar_foto' => ['nullable', 'boolean'],
                'marcas' => ['nullable', 'array'],
                'marcas.*' => ['integer', 'exists:marcas,id'],
            ],
            Categoria::Oracoes => ['referencia' => $curto(190, $publicar)],
            Categoria::Missa => [
                'posicao' => $curto(40),
                'sacerdote' => ['nullable', 'string', self::LONGO],
                'povo' => ['nullable', 'string', self::LONGO],
                'chamada' => $curto(255),
                'referencia' => $curto(190),
                'rotulo' => $curto(60),
                'icone' => $curto(20),
            ],
            Categoria::Reflexoes => ['rotulo' => $curto(60, $publicar), 'chamada' => $curto(255, $publicar)],
        };
    }

    public function messages(): array
    {
        return parent::messages() + [
            'misterio.between' => 'Use um número de 1 a 5.',
            'misterio.integer' => 'Use um número de 1 a 5.',
            'link_destino.regex' => 'Use um endereço deste site, começando com /. Exemplo: /missa',
            'link_destino.required_with' => 'Informe o endereço do botão.',
            'link_texto.required_with' => 'Informe o texto do botão.',
            'foto.max' => 'A foto passa de 8 MB. Escolha uma menor.',
            'foto.mimes' => 'Envie uma foto JPG, PNG ou WebP.',
            'foto.uploaded' => 'A foto não chegou inteira ou passa de 8 MB. Tente de novo.',
            'foto_credito.required' => 'Informe o crédito e a licença da foto.',
            'foto_descricao.required' => 'Descreva a foto.',
            'secao_id.exists' => 'Escolha uma seção da lista.',
        ];
    }
}
