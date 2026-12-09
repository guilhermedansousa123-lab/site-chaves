<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FuncionarioRegistrationController extends Controller
{
    public function create(): View
    {
        return view('funcionarios.registration');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:funcionarios,email', 'unique:users,email'],
            'cargo' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'email.unique' => 'Este e-mail já está cadastrado. Use outro e-mail para criar uma nova conta.',
            'password.required' => 'Informe uma senha para entrar no sistema.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.',
            'foto.image' => 'Selecione um arquivo de imagem válido.',
            'foto.mimes' => 'A foto deve estar no formato JPG, JPEG, PNG ou WEBP.',
            'foto.extensions' => 'A foto deve estar no formato JPG, JPEG, PNG ou WEBP.',
            'foto.max' => 'A foto deve ter no máximo 2 MB.',
            'foto.uploaded' => 'A imagem não foi enviada. Selecione o arquivo novamente e tente outra vez.',
        ]);

        DB::transaction(function () use ($dados, $request): void {
            User::create([
                'name' => $dados['nome'],
                'email' => $dados['email'],
                'password' => $dados['password'],
            ]);

            $funcionario = Funcionario::create([
                'nome' => $dados['nome'],
                'email' => $dados['email'],
                'cargo' => $dados['cargo'],
            ]);

            if ($request->hasFile('foto')) {
                $funcionario->update([
                    'foto_path' => $request->file('foto')->store('funcionarios/'.$funcionario->id, 'local'),
                ]);
            }
        });

        return redirect()->route('login')
            ->with('status', 'Conta criada com sucesso. Entre com seu e-mail e sua senha.');
    }
}
