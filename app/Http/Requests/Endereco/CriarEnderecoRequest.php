<?php

namespace App\Http\Requests\Endereco;

use Illuminate\Foundation\Http\FormRequest;

class CriarEnderecoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $this->merge([
            'cep' => preg_replace('/\D/', '', $this->cep),
        ]);
    }

    public function rules(): array
    {
        return [
            'cep' => ['required', 'string', 'max:8'],
            'rua' => ['required', 'string', 'max:100'],
            'numero' => ['required', 'string', 'max:10'],
            'complemento' => ['nullable', 'string', 'max:50'],
            'bairro' => ['required', 'string', 'max:50'],
            'cidade' => ['required', 'string', 'max:50'],
            'estado' => ['required', 'string', 'max:2'],
        ];
    }

    public function messages()
    {
        return [
            'cep.required' => 'O CEP é obrigatório',
            'cep.max' => 'O CEP deve ter no máximo 8 caracteres',
            'rua.required' => 'A rua é obrigatória',
            'rua.max' => 'A rua deve ter no máximo 100 caracteres',
            'numero.required' => 'O número é obrigatório',
            'numero.max' => 'O número deve ter no máximo 10 caracteres',
            'bairro.required' => 'O bairro é obrigatório',
            'bairro.max' => 'O bairro deve ter no máximo 50 caracteres',
            'cidade.required' => 'A cidade é obrigatória',
            'cidade.max' => 'A cidade deve ter no máximo 50 caracteres',
            'estado.required' => 'O estado é obrigatório',
            'estado.max' => 'O estado deve ter no máximo 2 caracteres',
        ];
    }
}