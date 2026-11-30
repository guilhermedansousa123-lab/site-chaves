<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\AdminToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required_without:senha', 'string'],
            'senha' => ['required_without:password', 'string'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();
        $password = $credentials['password'] ?? $credentials['senha'];

        if (! $user || ! Hash::check($password, $user->password)) {
            return response()->json(['message' => 'Email ou senha incorretos.'], 401);
        }

        $plainTextToken = Str::random(64);
        $expiresAt = now()->addDays(7);

        AdminToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $plainTextToken),
            'expires_at' => $expiresAt,
        ]);

        return response()->json([
            'token_type' => 'Bearer',
            'access_token' => $plainTextToken,
            'expires_at' => $expiresAt,
            'user' => $user->only(['id', 'name', 'email']),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $plainTextToken = $request->bearerToken();

        if (! $plainTextToken) {
            return response()->json(['message' => 'Token Bearer não informado.'], 401);
        }

        $userToken = AdminToken::query()
            ->where('token', hash('sha256', $plainTextToken))
            ->where('expires_at', '>', now())
            ->first();

        if (! $userToken) {
            return response()->json(['message' => 'Token inválido ou expirado.'], 401);
        }

        $userToken->delete();

        return response()->json(null, 204);
    }

    public function index(): JsonResponse
    {
        $admins = Admin::query()->with('user:id,name,email')->get();

        return response()->json($admins);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id', Rule::unique('admins', 'user_id')],
        ]);

        $admin = Admin::create($validated)->load('user:id,name,email');

        return response()->json($admin, 201);
    }

    public function show(Admin $admin): JsonResponse
    {
        return response()->json($admin->load('user:id,name,email'));
    }

    public function update(Request $request, Admin $admin): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('admins', 'user_id')->ignore($admin),
            ],
        ]);

        $admin->update($validated);

        return response()->json($admin->refresh()->load('user:id,name,email'));
    }

    public function destroy(Admin $admin): JsonResponse
    {
        $admin->delete();

        return response()->json(null, 204);
    }
}
