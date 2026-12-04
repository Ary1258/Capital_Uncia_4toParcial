<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Autenticación de la API v1.
 *
 * Acepta dos formas:
 *  1. Sesión web activa (fetch desde el panel, mismo origen).
 *  2. Token personal en `Authorization: Bearer <token>` (Postman, curl, apps).
 */
class AuthenticateApi
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('web')->check()) {
            return $next($request);
        }

        $plain = $request->bearerToken();

        if (is_string($plain) && $plain !== '') {
            $token = ApiToken::query()
                ->with('user')
                ->where('token_hash', ApiToken::hashToken($plain))
                ->first();

            if ($token !== null && $token->user !== null && $token->isValid()) {
                $token->forceFill(['last_used_at' => now()])->save();

                Auth::guard('web')->setUser($token->user);

                return $next($request);
            }
        }

        return response()->json([
            'message' => 'No autenticado. Envía Authorization: Bearer <token> o inicia sesión en el panel.',
        ], 401, ['WWW-Authenticate' => 'Bearer']);
    }
}
