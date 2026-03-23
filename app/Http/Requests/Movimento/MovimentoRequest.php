<?php

namespace App\Http\Requests\Movimento;

use Illuminate\Foundation\Http\FormRequest;

class MovimentoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    protected function prepareForValidation()
    {
        if ($this->valor_movimento) {
            $valor = str_replace('.', '', $this->valor_movimento);
            $valor = str_replace(',', '.', $valor);

            $this->merge([
                'valor_movimento' => $valor
            ]);
        }
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'tipo_movimento' => 'required|in:1,2',
            'data_movimento' => 'required|date',
            'valor_movimento' => 'required|numeric|min:0',
            'obs_movimento' => 'nullable|string|max:45',
            'id_conta' => 'required|exists:table_conta,id_conta',
            'id_empresa' => 'required|exists:table_empresa,id_empresa',
            'id_categoria' => 'required|exists:table_categoria,id_categoria',
        ];
    }

    public function messages()
    {
        return [
            'tipo_movimento.required' => 'Selecione o tipo de movimento',
            'tipo_movimento.in' => 'Tipo inválido',
            'data_movimento.required' => 'Data é obrigatória',
            'valor_movimento.required' => 'Valor é obrigatório',
            'id_conta.required' => 'Selecione uma conta',
            'id_conta.exists' => 'Conta inválida',
            'id_empresa.required' => 'Selecione uma empresa',
            'id_empresa.exists' => 'Empresa inválida',
            'id_categoria.required' => 'Selecione uma categoria',
            'id_categoria.exists' => 'Categoria inválida',
        ];
    }
}
