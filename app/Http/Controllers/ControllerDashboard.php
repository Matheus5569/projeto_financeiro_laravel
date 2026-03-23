<?php

namespace App\Http\Controllers;

use App\Models\MovimentoModel;
use Inertia\Inertia;

class ControllerDashboard extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalEntradas = MovimentoModel::where('id_usuario', $userId)
            ->where('tipo_movimento', 1)
            ->sum('valor_movimento');

        $totalSaidas = MovimentoModel::where('id_usuario', $userId)
            ->where('tipo_movimento', 2)
            ->sum('valor_movimento');

        $ultimosMovimentos = MovimentoModel::with([
            'empresa:id_empresa,nome_empresa',
            'conta:id_conta,banco_conta'
        ])
        ->where('id_usuario', $userId)
        ->orderBy('data_movimento','desc')
        ->limit(3)
        ->get();

        return Inertia::render('Dashboard', [
            'totalEntradas' => $totalEntradas,
            'totalSaidas' => $totalSaidas,
            'ultimosMovimentos' => $ultimosMovimentos
        ]);
    }
}