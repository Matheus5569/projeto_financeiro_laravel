<?php

namespace App\Http\Requests\Categoria;

use Illuminate\Foundation\Http\FormRequest;

class EditarCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_categoria' => ['required', 'integer', 'exists:table_categoria,id_categoria'], // ← DIFERENÇA!
            'nome_categoria' => 'required|string|max:35',
        ];
    }

    public function messages()
    {
        return [
            'id_categoria.required' => 'ID da categoria é obrigatório',
            'id_categoria.exists' => 'Categoria não encontrada',
            'nome_categoria.required' => 'O nome da categoria é obrigatório',
            'nome_categoria.max' => 'O nome deve ter no máximo 35 caracteres',
        ];
    }
}