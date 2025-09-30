<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Verificar si el usuario está activo
        if (!$user->isActive()) {
            Auth::logout();
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tu cuenta está desactivada'
                ], 403);
            }
            return redirect()->route('login')->withErrors([
                'username' => 'Tu cuenta está desactivada'
            ]);
        }

        // Verificar si el usuario tiene uno de los roles permitidos
        if (!in_array($user->rol, $roles)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para acceder a esta funcionalidad'
                ], 403);
            }
            
            return redirect()->route('dashboard')->withErrors([
                'error' => 'No tienes permisos para acceder a esta funcionalidad'
            ]);
        }

        return $next($request);
    }
}
