<?php

namespace App\Http\Controllers\Movimento;

use App\Http\Controllers\Controller;
use App\Http\Requests\Movimento\EditarMovimentoRequest;
use App\Http\Requests\Movimento\MovimentoRequest;
use App\Models\CategoriaModel;
use App\Models\ContaModel;
use App\Models\EmpresaModel;
use App\Models\MovimentoModel;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Exception;
use DB;

class ControllerMovimento extends Controller
{

    // LISTAR MOVIMENTOS
    public function movimento(Request $request)
    {
        $movimentos = MovimentoModel::with([
            'conta:id_conta,banco_conta,agencia_conta',
            'empresa:id_empresa,nome_empresa',
            'categoria:id_categoria,nome_categoria'
        ])
            ->where('id_usuario', auth()->id())
            ->orderBy('data_movimento', 'desc')
            ->get();

        $contas = ContaModel::where('id_usuario', auth()->id())->get();
        $empresas = EmpresaModel::where('id_usuario', auth()->id())->get();
        $categorias = CategoriaModel::where('id_usuario', auth()->id())->get();

        return Inertia::render('movimento/Movimento_lista', [
            'movs' => $movimentos,
            'contas' => $contas,
            'empresas' => $empresas,
            'categorias' => $categorias
        ]);
    }


    // TELA PERSISTIR
    public function persistir($id = null)
    {
        $movimento = null;

        if ($id) {
            $movimento = MovimentoModel::where('id_usuario', auth()->id())
                ->with(['conta', 'empresa', 'categoria'])
                ->where('id_movimento', $id)
                ->first();
        }

        $contas = ContaModel::where('id_usuario', auth()->id())->get();
        $empresas = EmpresaModel::where('id_usuario', auth()->id())->get();
        $categorias = CategoriaModel::where('id_usuario', auth()->id())->get();

        return Inertia::render('movimento/Movimento_persistir', [
            'movimento' => $movimento,
            'idmovimento' => $id,
            'contas' => $contas,
            'empresas' => $empresas,
            'categorias' => $categorias
        ]);
    }


    // CRIAR MOVIMENTO
    public function create(MovimentoRequest $request)
    {
       
        try {

            DB::beginTransaction();

            $movimento = MovimentoModel::create([
                'tipo_movimento' => $request->tipo_movimento,
                'data_movimento' => $request->data_movimento,
                'valor_movimento' => $request->valor_movimento,
                'obs_movimento' => $request->obs_movimento,
                'id_conta' => $request->id_conta,
                'id_empresa' => $request->id_empresa,
                'id_categoria' => $request->id_categoria,
                'id_usuario' => auth()->id()
            ]);

            $conta = ContaModel::where('id_conta', $request->id_conta)
                ->where('id_usuario', auth()->id())
                ->firstOrFail();

            $this->aplicarMovimento(
                $conta,
                $request->tipo_movimento,
                $request->valor_movimento
            );

            DB::commit();

            return redirect()
                ->route('movimento.lista')
                ->with('success', 'Movimento criado com sucesso!');

        } catch (Exception $e) {

            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Erro ao criar movimento')
                ->withInput();
        }
    }


    // ATUALIZAR MOVIMENTO
    public function update(EditarMovimentoRequest $request, $id_movimento)
    {
        $conn = DB::connection();
        try {

            $conn->beginTransaction();
            $movimento = MovimentoModel::where('id_movimento', $id_movimento)
                ->where('id_usuario', auth()->id())
                ->firstOrFail();
            $contaOriginal = ContaModel::where('id_conta', $movimento->id_conta)
                ->where('id_usuario', auth()->id())
                ->firstOrFail();
            $this->reverterMovimento(
                $contaOriginal,
                $movimento->tipo_movimento,
                $movimento->valor_movimento
            );

            $movimento->update([
                'tipo_movimento' => $request->tipo_movimento,
                'data_movimento' => $request->data_movimento,
                'valor_movimento' => $request->valor_movimento,
                'obs_movimento' => $request->obs_movimento,
                'id_conta' => $request->id_conta,
                'id_empresa' => $request->id_empresa,
                'id_categoria' => $request->id_categoria,
            ]);



            $contaNova = ContaModel::where('id_conta', $request->id_conta)
                ->where('id_usuario', auth()->id())
                ->firstOrFail();

            $this->aplicarMovimento(
                $contaNova,
                $request->tipo_movimento,
                $request->valor_movimento
            );

            $conn->commit();

            return redirect()
                ->route('movimento.lista')
                ->with('success', 'Movimento atualizado com sucesso!');

        } catch (Exception $e) {

            $conn->rollBack();
            return redirect()->back()
                ->with('error', 'Erro ao atualizar movimento')
                ->withInput();
        }
    }


    // REMOVER MOVIMENTO
    public function remove($id_movimento)
    {
        try {

            DB::beginTransaction();

            $movimento = MovimentoModel::where('id_movimento', $id_movimento)
                ->where('id_usuario', auth()->id())
                ->firstOrFail();

            $conta = ContaModel::where('id_conta', $movimento->id_conta)
                ->where('id_usuario', auth()->id())
                ->firstOrFail();

            $this->reverterMovimento(
                $conta,
                $movimento->tipo_movimento,
                $movimento->valor_movimento
            );

            $movimento->delete();

            DB::commit();

            return redirect()
                ->route('movimento.lista')
                ->with('success', 'Movimento removido com sucesso!');

        } catch (Exception $e) {

            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Erro ao remover movimento');
        }
    }



    // APLICAR MOVIMENTO NA CONTA
    private function aplicarMovimento($conta, $tipo, $valor)
    {
        if ($tipo == 1) {
            $conta->saldo_conta += (float)$valor;
        } else {
            $conta->saldo_conta -= (float)$valor;
        }

        $conta->save();
    }


    // REVERTER MOVIMENTO NA CONTA
    private function reverterMovimento($conta, $tipo, $valor)
    {
        if ($tipo == 1) {
            $conta->saldo_conta -= (float)$valor;
        } else {
            $conta->saldo_conta += (float)$valor;
        }

        $conta->save();
    }

}