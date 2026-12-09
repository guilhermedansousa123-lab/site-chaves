<?php

use App\Http\Controllers\Admin\FuncionarioListController;
use App\Http\Controllers\Admin\FuncionarioManagementController;
use App\Http\Controllers\Admin\FuncionarioPhotoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuncionarioRegistrationController;
use App\Http\Controllers\KeyController;
use App\Http\Controllers\KeyImageController;
use App\Http\Controllers\LoanController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): RedirectResponse {
    return redirect()->route(auth()->check() ? 'dashboard' : 'register');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/admin/entrar', [AuthenticatedSessionController::class, 'create'])->name('admin.login');
    Route::post('/admin/entrar', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1')->name('admin.login.store');
});

Route::get('/cadastro-pessoa', [FuncionarioRegistrationController::class, 'create'])->name('funcionarios.public.create');
Route::post('/cadastro-pessoa', [FuncionarioRegistrationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('funcionarios.public.store');

Route::middleware('auth')->group(function (): void {
    Route::get('/painel', DashboardController::class)->name('dashboard');
    Route::get('/minha-foto', [FuncionarioPhotoController::class, 'own'])->name('funcionarios.own-photo');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::patch('/loans/{loan}/return', [LoanController::class, 'markReturned'])->name('loans.return');
    Route::get('/keys/{key}/image', KeyImageController::class)->name('keys.image');
    Route::resource('keys', KeyController::class)->except(['show']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/pessoas-cadastradas', FuncionarioListController::class)->name('funcionarios.index');
    Route::get('/pessoas-cadastradas/novo', [FuncionarioManagementController::class, 'create'])->name('funcionarios.create');
    Route::post('/pessoas-cadastradas', [FuncionarioManagementController::class, 'store'])->name('funcionarios.store');
    Route::get('/pessoas-cadastradas/{funcionario}/editar', [FuncionarioManagementController::class, 'edit'])->name('funcionarios.edit');
    Route::put('/pessoas-cadastradas/{funcionario}', [FuncionarioManagementController::class, 'update'])->name('funcionarios.update');
    Route::delete('/pessoas-cadastradas/{funcionario}', [FuncionarioManagementController::class, 'destroy'])->name('funcionarios.destroy');
    Route::get('/pessoas-cadastradas/{funcionario}/foto', FuncionarioPhotoController::class)->name('funcionarios.photo');
});
