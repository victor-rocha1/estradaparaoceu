<?php

namespace App\Http\Requests\Painel;

use App\Enums\Categoria;
use App\Models\Secao;
use Illuminate\Validation\Rule;

class ConteudoRequest extends FichaRequest
{
    private ?Secao $secao = null;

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

    protected function campos(): array
    {
        $publicar = $this->aoPublicar();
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
            'secao_id.exists' => 'Escolha uma seção da lista.',
        ];
    }
}
