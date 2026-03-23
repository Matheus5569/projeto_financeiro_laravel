<?php

namespace App\Http\Controllers\Categoria;

use App\Http\Controllers\Controller;
use App\Http\Requests\Categoria\CategoriaRequest;  // ← IMPORTADO
use App\Http\Requests\Categoria\EditarCategoriaRequest;
use App\Models\CategoriaModel;
use App\Models\MovimentoModel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ControllerCategoria extends Controller
{
    public function categoria()
    {
        $categorias = CategoriaModel::where('id_usuario', auth()->id())
            ->orderBy('nome_categoria')
            ->get();

        return Inertia::render('categoria/Categoria_listar', [
            'categorias' => $categorias
        ]);
    }

    // PODE REMOVER O categoria_persistir SE FOR USAR MODAL
    // Se for usar modal, pode apagar esse método inteiro

    public function categoria_create(CategoriaRequest $request)
    {
        CategoriaModel::create([
            'nome_categoria' => $request->nome_categoria,
            'id_usuario' => auth()->id()
        ]);

        return redirect()->route('categoria.lista')
            ->with('success', 'Categoria criada!');
    }

    public function categoria_update(EditarCategoriaRequest $request, $id_categoria)
    {
        $categoria = CategoriaModel::where('id_usuario', auth()->id())
            ->findOrFail($id_categoria);

        $categoria->update([
            'nome_categoria' => $request->nome_categoria
        ]);

        return redirect()->route('categoria.lista')
            ->with('success', 'Categoria atualizada!');
    }

public function categoria_remove($id_categoria)
{
    $categoria = CategoriaModel::where('id_usuario', auth()->id())
        ->findOrFail($id_categoria);

    $existeMovimento = MovimentoModel::where('id_categoria', $categoria->id_categoria)
        ->where('id_usuario', auth()->id())
        ->count();

    if ($existeMovimento > 0) {
        return redirect()->route('categoria.lista')
            ->with('error', 'Não é possível excluir esta categoria pois existem movimentos vinculados.');
    }

    $categoria->delete();

    return redirect()->route('categoria.lista')
        ->with('success', 'Categoria excluída com sucesso.');
}
}