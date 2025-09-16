<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateUserOrEmployee
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar se o usuário está autenticado (guard padrão)
        if (Auth::check()) {
            return $next($request);
        }

        // Verificar se o funcionário está autenticado
        if (Auth::guard('employee')->check()) {
            return $next($request);
        }

        // Se nenhum dos dois estiver autenticado, redirecionar para login
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Redirecionar para a página de login do usuário por padrão
        return redirect()->guest(route('login'));
    }
}
