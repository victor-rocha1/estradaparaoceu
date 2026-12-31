<?php

namespace App\Http\Requests\Painel;

use Illuminate\Validation\Rule;

class CapituloRequest extends FichaRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        $this->merge(['passagens' => $this->partes('passagens')]);
    }

    protected function campos(): array
    {
        $publicar = $this->aoPublicar();

        return [
            'livro_id' => ['required', 'exists:livros,id'],
            'numero' => ['required', 'integer', 'between:1,200',
                Rule::unique('capitulos')->where('livro_id', $this->input('livro_id'))->ignore($this->route('capitulo'))],
            'titulo' => ['required', 'string', 'max:160'],
            'resumo' => [$publicar, 'string', self::LONGO],
            'passagens' => [$publicar, 'array', 'max:60'],
            'passagens.*.versiculos' => ['nullable', 'string', 'max:20'],
            'passagens.*.titulo' => [$publicar, 'string', 'max:160'],
            'passagens.*.resumo' => [$publicar, 'string', self::LONGO],
            'passagens.*.explicacao' => [$publicar, 'string', self::LONGO],
            'passagens.*.catecismo' => ['nullable', 'string', self::LONGO, ...($publicar === 'required' ? ['regex:/\d/'] : [])],
            'passagens.*.complemento' => ['nullable', 'string', self::LONGO],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'numero.required' => 'Informe o número do capítulo.',
            'numero.integer' => 'Use um número inteiro.',
            'numero.between' => 'Use um número inteiro.',
            'numero.unique' => 'O capítulo :input já existe. Abra-o para editar.',
            'passagens.required' => 'Escreva ao menos uma passagem para publicar.',
            'passagens.*.catecismo.regex' => 'Falta o número do parágrafo do Catecismo, como em CIC 302. Se o texto não cita o Catecismo, passe para Explicação e deixe este campo em branco.',
        ];
    }
}
