<?php

use App\Http\Controllers\Conta\ControllerConta;
use App\Http\Controllers\Categoria\ControllerCategoria;
use App\Http\Controllers\Empresa\ControllerEmpresa;
use App\Http\Controllers\Movimento\ControllerMovimento;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerDashboard;
use Inertia\Inertia;
use Laravel\Fortify\Features;


Route::get('/', function () {
    return redirect('/login');
})->name('home');


Route::get('/dashboard', [ControllerDashboard::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');
// ========== CONTAS ==========
Route::prefix('/conta')->middleware(['auth'])->group(function () {

    Route::get('/', [ControllerConta::class, 'conta'])->name('conta.lista');
    Route::get('/persistir/{id?}', [ControllerConta::class, 'conta_persistir'])->name('conta.persistir');

    Route::post('/create', [ControllerConta::class, 'conta_create'])->name('conta.create');
    Route::put('/update/{id_conta}', [ControllerConta::class, 'conta_update'])->name('conta.update');
    Route::delete('/remove/{id_conta}', [ControllerConta::class, 'conta_remove'])->name('conta.remove');
});

// ========== CATEGORIAS ==========
Route::prefix('/categoria')->middleware(['auth'])->group(function () {
    Route::get('/', [ControllerCategoria::class, 'categoria'])->name('categoria.lista');
    Route::post('/create', [ControllerCategoria::class, 'categoria_create'])->name('categoria.create');
    Route::put('/update/{id_categoria}', [ControllerCategoria::class, 'categoria_update'])->name('categoria.update');
    Route::delete('/remove/{id_categoria}', [ControllerCategoria::class, 'categoria_remove'])->name('categoria.remove');
});

// ========== EMPRESAS ==========
Route::prefix('/empresa')->middleware(['auth'])->group(function () {

    Route::get('/', [ControllerEmpresa::class, 'empresa'])->name('empresa.lista');
    Route::get('/persistir/{id?}', [ControllerEmpresa::class, 'empresa_persistir'])->name('empresa.persistir');

    Route::post('/create', [ControllerEmpresa::class, 'empresa_create'])->name('empresa.create');
    Route::put('/update/{id_empresa}', [ControllerEmpresa::class, 'empresa_update'])->name('empresa.update');
    Route::delete('/remove/{id_empresa}', [ControllerEmpresa::class, 'empresa_remove'])->name('empresa.remove');
});

// ========== MOVIMENTOS ==========
Route::prefix('/movimento')->middleware(['auth'])->group(function () {
    Route::get('/', [ControllerMovimento::class, 'movimento'])->name('movimento.lista');
    Route::get('/persistir/{id?}', [ControllerMovimento::class, 'persistir'])->name('movimento.persistir');

    Route::post('/create', [ControllerMovimento::class, 'create'])->name('movimento.create');
    Route::put('/update/{id_movimento}', [ControllerMovimento::class, 'update'])->name('movimento.update');
    Route::delete('/remove/{id_movimento}', [ControllerMovimento::class, 'remove'])->name('movimento.remove');

});

require __DIR__ . '/settings.php';