<?php

namespace App\Http\Controllers\Empresa;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Empresa\EditarEmpresaRequest;
use App\Http\Requests\Empresa\EmpresaRequest;
use App\Models\EmpresaModel;
use App\Models\MovimentoModel;
use Inertia\Inertia;

class ControllerEmpresa extends Controller
{
    public function empresa()
    {
        $empresas = EmpresaModel::where('id_usuario', auth()->id())
            ->orderBy('nome_empresa')
            ->get();

              $empresas->map(function($empresa) {
        $empresa->cnpj_formatado = Helper::formatarCNPJ($empresa->cnpj);
        return $empresa;
    });
        return Inertia::render('empresa/Empresa_listar', [
            'empresas' => $empresas
        ]);
    }

    public function empresa_persistir($id = null)
    {
        $empresa = null;
        if ($id) {
            $empresa = EmpresaModel::where('id_usuario', auth()->id())
                ->findOrFail($id);
        }

        return Inertia::render('empresa/Empresa_persistir', [
            'empresa' => $empresa
        ]);
    }

    public function empresa_create(EmpresaRequest $request)
    {
        EmpresaModel::create([
            'nome_empresa' => $request->nome_empresa,
            'cnpj' => $request->cnpj,  
            'telefone_empresa' => $request->telefone_empresa,
            'cep' => $request->cep,
            'rua' => $request->rua,
            'numero' => $request->numero,
            'complemento' => $request->complemento,
            'bairro' => $request->bairro,
            'cidade' => $request->cidade,
            'estado' => $request->estado,
            'id_usuario' => auth()->id()
        ]);

        return redirect()->route('empresa.lista')->with('success', 'Empresa criada!');
    }

    public function empresa_update(EditarEmpresaRequest $request, $id_empresa)
    {
        $empresa = EmpresaModel::where('id_usuario', auth()->id())
            ->findOrFail($id_empresa);

        $empresa->update([
            'nome_empresa' => $request->nome_empresa,
            'cnpj' => $request->cnpj,
            'telefone_empresa' => $request->telefone_empresa,
            'cep' => $request->cep,
            'rua' => $request->rua,
            'numero' => $request->numero,
            'complemento' => $request->complemento,
            'bairro' => $request->bairro,
            'cidade' => $request->cidade,
            'estado' => $request->estado,
        ]);

        return redirect()->route('empresa.lista')->with('success', 'Empresa atualizada!');
    }

  public function empresa_remove($id_empresa)
{
    $empresa = EmpresaModel::where('id_usuario', auth()->id())
        ->findOrFail($id_empresa);

    $existeMovimento = MovimentoModel::where('id_empresa', $id_empresa)
        ->exists();

    if ($existeMovimento) {
        return redirect()->route('empresa.lista')
            ->with('error', 'Não é possível excluir esta empresa pois existem movimentos vinculados.');
    }

    $empresa->delete();

    return redirect()->route('empresa.lista')
        ->with('success', 'Empresa excluída com sucesso.');
}
}