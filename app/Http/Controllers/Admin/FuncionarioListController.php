<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Funcionario;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FuncionarioListController extends Controller
{
    public function __invoke(Request $request): View
    {
        $termo = trim($request->string('search')->toString());

        $funcionarios = Funcionario::query()
            ->when($termo !== '', fn ($query) => $query->where('nome', 'like', '%'.$termo.'%'))
            ->orderBy('nome')
            ->paginate(12)
            ->withQueryString();

        return view('admin.funcionarios.index', compact('funcionarios', 'termo'));
    }
}
