<?php

namespace App\Http\Requests\Painel;

use App\Enums\Categoria;
use App\Models\Terco;
use Illuminate\Validation\Rule;

class TercoRequest extends FichaRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        $this->merge(['passos' => $this->partes('passos'), 'meditacoes' => $this->partes('meditacoes')]);
    }

    protected function campos(): array
    {
        $publicar = $this->aoPublicar();

        return [
            'titulo' => ['required', 'string', 'max:120'],
            'duracao' => ['nullable', 'string', 'max:60'],
            'chamada' => [$publicar, 'string', 'max:255'],
            'introducao' => [$publicar, 'string', self::LONGO],
            'dica_titulo' => ['nullable', 'string', 'max:80', 'required_with:dica_texto'],
            'dica_texto' => ['nullable', 'string', self::LONGO, 'required_with:dica_titulo'],
            'passos' => [$publicar, 'array', 'max:60'],
            'passos.*.quando' => [$publicar, 'string', 'max:120'],
            'passos.*.faz' => [$publicar, 'string', self::LONGO],
            'passos.*.conta' => ['nullable', Rule::in(array_keys(Terco::CONTAS))],
            'meditacoes' => ['nullable', 'array', 'max:60'],
            'meditacoes.*.titulo' => [$publicar, 'string', 'max:120'],
            'meditacoes.*.referencia' => ['nullable', 'string', 'max:80'],
            'meditacoes.*.texto' => [$publicar, 'string', self::LONGO],
            'oracoes' => ['nullable', 'array'],
            'oracoes.*' => ['integer', Rule::exists('conteudos', 'id')->where('categoria', Categoria::Oracoes->value)],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'passos.required' => 'Escreva ao menos um passo para publicar.',
            'dica_titulo.required_with' => 'Dê um título para a dica.',
            'dica_texto.required_with' => 'Escreva o texto da dica.',
        ];
    }
}
