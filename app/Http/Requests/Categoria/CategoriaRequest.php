<?php

namespace App\Http\Requests\Categoria;

use Illuminate\Foundation\Http\FormRequest;

class CategoriaRequest extends FormRequest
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
    public function rules()
    {
        return [
            'nome_categoria' => 'required|string|max:35',
        ];
    }
    public function messages()
    {
        return [
            'nome_categoria.required' => 'O nome da categoria é obrigatório',
            'nome_categoria.max' => 'O nome deve ter no máximo 35 caracteres',
        ];
    }
}
