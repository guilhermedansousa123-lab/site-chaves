<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FuncionarioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Funcionario::jquery()->orderBy('nome')->get());
    }

    public function store(Request $request): JsonResponse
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

        return response()->json($funcionario->refresh(), 201);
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
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoAntiga = $funcionario->foto_path;

        if (isset($dados['senha'])) {
            $dados['senha'] = Hash::make($dados['senha']);
        }

        unset($dados['foto']);

        if ($request->hasFile('foto')) {
            $dados['foto_path'] = $request->file('foto')->store('funcionarios/'.$funcionario->id, 'local');
        }

        $funcionario->update($dados);

        if ($request->hasFile('foto')) {
            $this->deleteOwnedPhoto($fotoAntiga, $funcionario->id);
        }

        return response()->json($funcionario->refresh());
    }

    public function destroy(Funcionario $funcionario): JsonResponse
    {
        $foto = $funcionario->foto_path;
        $funcionario->delete();
        $this->deleteOwnedPhoto($foto, $funcionario->id);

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

    private function deleteOwnedPhoto(?string $path, int $funcionarioId): void
    {
        if ($path !== null && Str::startsWith($path, 'funcionarios/'.$funcionarioId.'/') && ! Str::contains($path, ['..', '\\'])) {
            Storage::disk('local')->delete($path);
        }
    }
}
