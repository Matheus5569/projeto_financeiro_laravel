<?php

namespace App\Http\Requests\Conta;

use Illuminate\Foundation\Http\FormRequest;

class ContaRequest extends FormRequest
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
            'agencia_conta' => preg_replace('/\D/', '', $this->agencia_conta ?? ''),
            'numero_conta' => preg_replace('/\D/', '', $this->numero_conta ?? ''),
            'saldo_conta' => $this->converterSaldo($this->saldo_conta),
        ]);
    }

    private function converterSaldo($saldo)
    {
        if ($saldo === null || $saldo === '') {
            return 0;
        }

        $saldo = str_replace('.', '', $saldo);
        $saldo = str_replace(',', '.', $saldo);

        return (float) $saldo;
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'banco_conta' => 'required|string|max:20',
            'agencia_conta' => 'required|string|max:8',
            'numero_conta' => 'required|string|max:12',
            'saldo_conta' => 'nullable|numeric',
        ];
    }
    public function messages()
    {
        return [
            'banco_conta.required' => 'O nome do banco é obrigatório',
            'agencia_conta.required' => 'A agência é obrigatória',
            'numero_conta.required' => 'O número da conta é obrigatório',
            'saldo_conta.numeric' => 'Saldo deve ser um número',
        ];
    }
}
