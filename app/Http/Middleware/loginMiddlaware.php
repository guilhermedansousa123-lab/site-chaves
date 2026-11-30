<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class loginMiddlaware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('token') && $request->has('user_id')) {
            $token = AdiminToken::where('usuario_id', $request->usuario_id)
                ->where('token', $request->token)
                ->where('expires_at', '>', Carbon::now())
                ->first();

            if ($userToken) {
                return $next($request);
            }

            return response()->json(['message' => 'Token inválido ou expirado.'], 200);
        } else {
            return response()->json(['message' => 'Token ou user_id não fornecido.'], 200);
        }
    }
}
