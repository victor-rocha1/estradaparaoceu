<?php

namespace App\Http\Requests\Painel;

use App\Models\Livro;
use Illuminate\Validation\Rule;

class LivroRequest extends FichaRequest
{
    protected function campos(): array
    {
        return [
            'nome' => ['required', 'string', 'max:60', Rule::unique('livros')->ignore($this->route('livro'))],
            'testamento' => ['required', Rule::in(array_keys(Livro::TESTAMENTOS))],
            'resumo' => [$this->aoPublicar(), 'string', self::LONGO],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + ['nome.required' => 'Informe o nome do livro.', 'nome.unique' => 'Já existe um livro com esse nome.'];
    }
}
