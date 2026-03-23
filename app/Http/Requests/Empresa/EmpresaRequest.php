<?php

namespace App\Http\Requests\Empresa;

use Illuminate\Foundation\Http\FormRequest;

class EmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation()
    {
        $this->merge([
            'telefone_empresa' => preg_replace('/\D/', '', $this->telefone_empresa ?? ''),
            'cep' => preg_replace('/\D/', '', $this->cep ?? ''),
        ]);
    }

    public function rules(): array
    {
        return [
            // Dados da empresa
            'nome_empresa' => 'required|string|max:45',
            'cnpj' => ['required', 'string', 'min:14', 'max:18'],
            'telefone_empresa' => 'nullable|string|max:14',

            // Endereço - QUASE TODOS OBRIGATÓRIOS
            'cep' => 'required|string|max:8',
            'rua' => 'required|string|max:100',
            'numero' => 'required|string|max:10',
            'complemento' => 'nullable|string|max:50',  // ← ÚNICO OPCIONAL
            'bairro' => 'required|string|max:50',
            'cidade' => 'required|string|max:50',
            'estado' => 'required|string|max:2',

            // Campo antigo (pode remover depois)
            'endereco_empresa' => 'nullable|string|max:200',
        ];
    }

    public function messages()
    {
        return [
            // Empresa
            'nome_empresa.required' => 'O nome da empresa é obrigatório',
            'nome_empresa.max' => 'O nome deve ter no máximo 45 caracteres',
            'cnpj.max' => 'CNPJ inválido',
            'cnpj.min' => 'O CNPJ deve ter pelo menos 14 caracteres',
            'telefone_empresa.max' => 'O telefone deve ter no máximo 14 caracteres',

            // Endereço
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