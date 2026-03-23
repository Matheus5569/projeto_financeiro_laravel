<?php

namespace App\Http\Controllers\Conta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Conta\ContaRequest;
use App\Http\Requests\Conta\EditarContaRequest;
use App\Models\Conta;
use App\Models\ContaModel;
use App\Models\MovimentoModel;
use inertia\inertia;

class ControllerConta extends Controller
{
    public function conta()
    {
        $contas = ContaModel::where('id_usuario', auth()->id())->get();

        return Inertia::render('conta/Conta_listar', [
            'contas' => $contas
        ]);
    }

    public function conta_persistir($id = null)
    {
        $conta = null;
        if ($id) {
            $conta = ContaModel::where('id_usuario', auth()->id())->findOrFail($id);
        }

        return Inertia::render('conta/Conta_persistir', [
            'conta' => $conta
        ]);
    }

    public function conta_create(ContaRequest $request)
    {
        $request->validate([
            'banco_conta' => 'required|max:20',
            'agencia_conta' => 'required|max:8',
            'numero_conta' => 'required|max:12',
            'tipo_conta' => 'required|in:corrente,poupanca',
            'saldo_conta' => 'nullable|numeric',
        ]);

        ContaModel::create([
            'banco_conta' => $request->banco_conta,
            'agencia_conta' => $request->agencia_conta,
            'numero_conta' => $request->numero_conta,
            'tipo_conta' => $request->tipo_conta,
            'saldo_conta' => $request->saldo_conta ?? 0,
            'id_usuario' => auth()->id()
        ]);

        return redirect()->route('conta.lista')->with('success', 'Conta criada!');
    }

    public function conta_update(EditarContaRequest $request, $id_conta)
    {
        $conta = ContaModel::where('id_usuario', auth()->id())->findOrFail($id_conta);

        $request->validate([
            'banco_conta' => 'required|max:20',
            'agencia_conta' => 'required|max:8',
            'numero_conta' => 'required|max:12',
            'tipo_conta' => 'required|in:corrente,poupanca',
            'saldo_conta' => 'nullable|numeric',

        ]);

        $conta->update($request->all());

        return redirect()->route('conta.lista')->with('success', 'Conta atualizada!');
    }

    public function conta_remove($id_conta)
    {
        $conta = ContaModel::where('id_usuario', auth()->id())
            ->findOrFail($id_conta);

        $existeMovimento = MovimentoModel::where('id_conta', $id_conta)->exists();

        if ($existeMovimento) {
            return redirect()->route('conta.lista')
                ->with('error', 'Não é possível excluir esta conta pois existem movimentos vinculados.');
        }

        $conta->delete();

        return redirect()->route('conta.lista')
            ->with('success', 'Conta removida com sucesso.');
    }
}