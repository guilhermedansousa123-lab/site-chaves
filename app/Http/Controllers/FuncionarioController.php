<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class FuncionarioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Funcionario::query()->orderBy('nome')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:funcionarios,email'],
            'senha' => ['required', 'string', 'min:8'],
            'cargo' => ['required', 'string', 'max:255'],
        ]);
        $dados['senha'] = Hash::make($dados['senha']);

        $funcionario = Funcionario::create($dados);

        return response()->json($funcionario, 201);
    }

    public function show(Funcionario $funcionario): JsonResponse
    {
        return response()->json($funcionario);
    }

    public function update(Request $request, Funcionario $funcionario): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('funcionarios', 'email')->ignore($funcionario->id)],
            'senha' => ['nullable', 'string', 'min:8'],
            'cargo' => ['required', 'string', 'max:255'],
        ]);

        if (isset($dados['senha'])) {
            $dados['senha'] = Hash::make($dados['senha']);
        }

        $funcionario->update($dados);

        return response()->json($funcionario->refresh());
    }

    public function destroy(Funcionario $funcionario): JsonResponse
    {
        $funcionario->delete();

        return response()->json(null, 204);
    }

    public function salvar_funcionario(Request $request): JsonResponse
    {
        return $this->store($request);
    }

    public function ver_funcionario(Request $request): JsonResponse
    {
        $dados = $request->validate(['id' => ['required', 'integer', 'exists:funcionarios,id']]);

        return response()->json(Funcionario::findOrFail($dados['id']));
    }

    public function alterar_funcionario(Request $request): JsonResponse
    {
        $dados = $request->validate(['id' => ['required', 'integer', 'exists:funcionarios,id']]);

        return $this->update($request, Funcionario::findOrFail($dados['id']));
    }

    public function deletar_funcionario(Request $request): JsonResponse
    {
        $dados = $request->validate(['id' => ['required', 'integer', 'exists:funcionarios,id']]);

        return $this->destroy(Funcionario::findOrFail($dados['id']));
    }
}
