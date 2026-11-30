<?php

namespace App\Http\Middleware;

use App\Models\AdminToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainTextToken = $request->bearerToken();

        if (! $plainTextToken) {
            return response()->json(['message' => 'Token Bearer não informado.'], 401);
        }

        $userToken = AdminToken::query()
            ->with('user.admin')
            ->where('token', hash('sha256', $plainTextToken))
            ->where('expires_at', '>', now())
            ->first();

        if (! $userToken || ! $userToken->user) {
            return response()->json(['message' => 'Token inválido ou expirado.'], 401);
        }

        if (! $userToken->user->admin) {
            return response()->json(['message' => 'Acesso permitido somente para administradores.'], 403);
        }

        $request->attributes->set('userToken', $userToken);

        return $next($request);
    }
}
