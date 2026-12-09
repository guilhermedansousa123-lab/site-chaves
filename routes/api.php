<?php

use App\Http\Controllers\Admin\FuncionarioPhotoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\V1\LoanController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::middleware('admin-token')->group(function (): void {
    Route::get('/funcionarios', [FuncionarioController::class, 'index'])->name('funcionarios.index');
    Route::post('/funcionarios', [FuncionarioController::class, 'store'])->name('funcionarios.store');
    Route::get('/funcionarios/{funcionario}', [FuncionarioController::class, 'show'])->name('funcionarios.show');
    Route::get('/funcionarios/{funcionario}/foto', FuncionarioPhotoController::class)->name('funcionarios.photo');
    Route::put('/funcionarios/{funcionario}', [FuncionarioController::class, 'update'])->name('funcionarios.update');
    Route::delete('/funcionarios/{funcionario}', [FuncionarioController::class, 'destroy'])->name('funcionarios.destroy');
});

Route::post('/salvar_usuario', [UsuarioController::class, 'salvar_usuario']);
Route::get('/ver_usuario', [UsuarioController::class, 'ver_usuario']);
Route::get('/usuarios', [UsuarioController::class, 'listar_usuarios']);
Route::get('/usuarios/simples', [UsuarioController::class, 'listar_usuarios_simples']);
Route::put('/alterar_usuario', [UsuarioController::class, 'alterar_usuario']);
Route::delete('/deletar_usuario', [UsuarioController::class, 'deletar_usuario']);

Route::middleware('admin-token')->group(function (): void {
    Route::post('/salvar_funcionario', [FuncionarioController::class, 'salvar_funcionario']);
    Route::get('/ver_funcionario', [FuncionarioController::class, 'ver_funcionario']);
    Route::delete('/deletar_funcionario', [FuncionarioController::class, 'deletar_funcionario']);
    Route::put('/alterar_funcionario', [FuncionarioController::class, 'alterar_funcionario']);
});
Route::post('/salvar_emprestimo', [LoanController::class, 'store']);
Route::get('/emprestimos', [LoanController::class, 'index']);
Route::get('/emprestimos/simples', [LoanController::class, 'index']);
Route::get('/emprestimos/{loan}', [LoanController::class, 'show']);
Route::put('/emprestimos/{loan}', [LoanController::class, 'update']);
Route::delete('/emprestimos/{loan}', [LoanController::class, 'destroy']);

Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/logout', [AdminController::class, 'logout']);
