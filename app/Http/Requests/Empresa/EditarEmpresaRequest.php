<?php

namespace App\Http\Requests\Empresa;

use App\Http\Requests\Endereco\CriarEnderecoRequest;
use Illuminate\Foundation\Http\FormRequest;

class EditarEmpresaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

  public function prepareForValidation()
    {
        $this->merge([
            'cnpj' => preg_replace('/\D/', '', $this->cnpj),
            'cep' => preg_replace('/\D/', '', $this->cep),
            'telefone_empresa' => preg_replace('/\D/', '', $this->telefone_empresa),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $empresa = [
            'id_empresa' => ['required', 'integer', 'exists:table_empresa,id_empresa'],
            'nome_empresa' => ['required', 'string', 'max:45'],
            'cnpj' => ['required', 'min:14', 'max:14'],
            'telefone_empresa' => ['nullable', 'string', 'max:14'],
        ];

        $endereco = (new CriarEnderecoRequest())->rules();

        return array_merge($empresa, $endereco);
    }

    public function messages()
    {
        $empresa = [
            'required' => ':attribute é obrigatório',
            'string' => ':attribute deve ser uma string',
            'integer' => ':attribute deve ser um número inteiro',
            'min' => ':attribute deve ter no mínimo :min caracteres',
            'max' => ':attribute deve ter no máximo :max caracteres',
            'cnpj.min' => 'CNPJ deve ter 14 dígitos',
            'cnpj.max' => 'CNPJ deve ter 14 dígitos',
            'cnpj.required' => 'CNPJ é obrigatório',
            'nome_empresa.required' => 'Nome da empresa é obrigatório',
            'telefone_empresa.max' => 'Telefone deve ter no máximo 14 dígitos',
        ];

        $endereco = (new CriarEnderecoRequest())->messages();

        return array_merge($empresa, $endereco);
    }
}
