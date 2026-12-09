<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Funcionario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FuncionarioManagementController extends Controller
{
    public function create(): View
    {
        return view('admin.funcionarios.form', ['funcionario' => new Funcionario]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:funcionarios,email'],
            'senha' => ['required', 'string', 'min:8'],
            'cargo' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $dados['senha'] = Hash::make($dados['senha']);
        unset($dados['foto']);

        $funcionario = Funcionario::create($dados);
        if ($request->hasFile('foto')) {
            $funcionario->update([
                'foto_path' => $request->file('foto')->store('funcionarios/'.$funcionario->id, 'local'),
            ]);
        }

        return redirect()->route('admin.funcionarios.index')->with('status', 'Pessoa cadastrada com sucesso.');
    }

    public function edit(Funcionario $funcionario): View
    {
        return view('admin.funcionarios.form', compact('funcionario'));
    }

    public function update(Request $request, Funcionario $funcionario): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('funcionarios', 'email')->ignore($funcionario)],
            'senha' => ['nullable', 'string', 'min:8'],
            'cargo' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoAntiga = $funcionario->foto_path;
        if (filled($dados['senha'] ?? null)) {
            $dados['senha'] = Hash::make($dados['senha']);
        } else {
            unset($dados['senha']);
        }
        if ($request->hasFile('foto')) {
            $dados['foto_path'] = $request->file('foto')->store('funcionarios/'.$funcionario->id, 'local');
        }
        unset($dados['foto']);

        $funcionario->update($dados);
        if ($request->hasFile('foto')) {
            $this->deleteOwnedPhoto($fotoAntiga, $funcionario->id);
        }

        return redirect()->route('admin.funcionarios.index')->with('status', 'Cadastro atualizado com sucesso.');
    }

    public function destroy(Funcionario $funcionario): RedirectResponse
    {
        $foto = $funcionario->foto_path;
        $funcionario->delete();
        $this->deleteOwnedPhoto($foto, $funcionario->id);

        return redirect()->route('admin.funcionarios.index')->with('status', 'Cadastro removido com sucesso.');
    }

    private function deleteOwnedPhoto(?string $path, int $funcionarioId): void
    {
        if ($path !== null && Str::startsWith($path, 'funcionarios/'.$funcionarioId.'/') && ! Str::contains($path, ['..', '\\'])) {
            Storage::disk('local')->delete($path);
        }
    }
}
