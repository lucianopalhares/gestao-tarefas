<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @author L. Palharês Rosa <lucianopalharesrosa@hotmail.com>
 */
class UpdateTarefaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['sometimes', 'required', 'string', 'max:200'],
            'descricao' => ['nullable', 'string'],
            'categoria_id' => ['sometimes', 'required', 'uuid', 'exists:categorias,id'],
            'prioridade' => ['sometimes', 'required', Rule::in(['urgente', 'alta', 'media', 'baixa'])],
            'status' => ['sometimes', 'required', Rule::in(['pendente', 'em_andamento', 'concluida', 'cancelada'])],
            'data_vencimento' => ['sometimes', 'required', 'date'],
            'data_conclusao' => ['nullable', 'date'],
        ];
    }

    /**
     * Mensagens de validação customizadas
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'O título da tarefa é obrigatório.',
            'titulo.max' => 'O título não pode ter mais de 200 caracteres.',
            'categoria_id.required' => 'A categoria é obrigatória.',
            'categoria_id.uuid' => 'O ID da categoria deve ser um UUID válido.',
            'categoria_id.exists' => 'A categoria informada não existe.',
            'prioridade.required' => 'A prioridade é obrigatória.',
            'prioridade.in' => 'A prioridade deve ser: urgente, alta, media ou baixa.',
            'status.required' => 'O status é obrigatório.',
            'status.in' => 'O status deve ser: pendente, em_andamento, concluida ou cancelada.',
            'data_vencimento.required' => 'A data de vencimento é obrigatória.',
            'data_vencimento.date' => 'A data de vencimento deve ser uma data válida.',
            'data_conclusao.date' => 'A data de conclusão deve ser uma data válida.',
        ];
    }
}
