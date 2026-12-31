<?php

namespace App\Http\Requests\Painel;

use App\Support\Texto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * O que todo formulário do painel tem em comum: a ação escolhida, o revisor e a limpeza dos textos.
 * O rascunho exige só o mínimo; publicar exige os campos obrigatórios e o nome de quem revisou.
 */
abstract class FichaRequest extends FormRequest
{
    /** Uma coluna TEXT guarda 65 mil bytes; em português, este limite sempre cabe. */
    protected const LONGO = 'max:20000';

    /** @return array<string, mixed> */
    abstract protected function campos(): array;

    public function authorize(): bool
    {
        return (bool) $this->user()?->podeUsarPainel();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->campos() + [
            'acao' => ['required', 'in:rascunho,publicar,tirar,ver'],
            'revisor' => [$this->aoPublicar(), 'string', 'max:120'],
            'em_revisao' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Preencha para publicar.',
            'titulo.required' => 'Dê um título para salvar.',
            'revisor.required' => 'Informe quem revisou o texto para publicar.',
        ];
    }

    public function acao(): string
    {
        return (string) $this->input('acao');
    }

    protected function aoPublicar(): string
    {
        return $this->acao() === 'publicar' ? 'required' : 'nullable';
    }

    protected function prepareForValidation(): void
    {
        $limpar = function ($valor) use (&$limpar) {
            return is_array($valor) ? array_map($limpar, $valor) : (is_string($valor) ? Texto::limpar($valor) : $valor);
        };
        $this->merge($limpar($this->except(['_token', '_method', ...array_keys($this->allFiles())])));
    }

    /**
     * Partes que se repetem (passagens, passos). As que vieram em branco saem.
     * As chaves ficam como vieram, para o erro aparecer na parte certa da tela.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function partes(string $campo): array
    {
        $partes = $this->input($campo);

        return is_array($partes) ? array_filter($partes, fn ($parte) => is_array($parte) && array_filter($parte, 'filled')) : [];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->acao() === 'ver') {
            throw new HttpResponseException(response()->view('pages.painel.previa-incompleta', ['faltas' => $validator->errors()->all()], 422));
        }

        parent::failedValidation($validator);
    }
}
