<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAulaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create-classes') ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'min:3', 'max:120'],
            'modalidade' => ['required', Rule::in(config('academia.modalidades'))],
            'descricao' => ['nullable', 'string', 'max:1000'],
            'inicio_em' => ['required', 'date_format:Y-m-d\TH:i', 'after:now'],
            'duracao_minutos' => ['required', 'integer', 'between:15,180'],
            'vagas' => ['required', 'integer', 'between:1,50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'Informe o nome da aula.',
            'titulo.min' => 'O nome da aula deve ter pelo menos 3 caracteres.',
            'titulo.max' => 'O nome da aula pode ter no máximo 120 caracteres.',
            'modalidade.required' => 'Escolha a modalidade da aula.',
            'modalidade.in' => 'Escolha uma modalidade válida.',
            'descricao.max' => 'A descrição pode ter no máximo 1000 caracteres.',
            'inicio_em.required' => 'Informe a data e o horário da aula.',
            'inicio_em.date_format' => 'Informe uma data e horário válidos.',
            'inicio_em.after' => 'A aula deve começar em uma data futura.',
            'duracao_minutos.required' => 'Informe a duração da aula.',
            'duracao_minutos.between' => 'A duração deve ser de 15 a 180 minutos.',
            'vagas.required' => 'Informe o número de vagas.',
            'vagas.between' => 'A aula deve ter de 1 a 50 vagas.',
        ];
    }
}
