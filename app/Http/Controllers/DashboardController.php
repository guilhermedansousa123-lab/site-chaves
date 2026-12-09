<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Funcionario;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('dashboard.index', [
            'activeCount' => Emprestimo::whereNull('returned_at')->count(),
            'recentLoans' => Emprestimo::with('chave')->latest('loaned_at')->limit(5)->get(),
            'funcionario' => Funcionario::query()
                ->where('email', $request->user()->email)
                ->first(),
        ]);
    }
}
