<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Acta;

class OwnActaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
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

        // Los administradores y presidente_tse pueden acceder a todas las actas
        if ($user->isAdmin() || $user->isPresidenteTSE()) {
            return $next($request);
        }

        // Para usuarios normales, verificar que solo accedan a sus propias actas
        if ($user->rol === 'user') {
            $actaId = $request->route('acta') ?? $request->route('id');
            
            if ($actaId) {
                $acta = Acta::find($actaId);
                
                if (!$acta) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Acta no encontrada'
                        ], 404);
                    }
                    return redirect()->route('actas.index')->withErrors([
                        'error' => 'Acta no encontrada'
                    ]);
                }

                // Verificar que el acta pertenece al usuario
                if ($acta->user_id !== $user->id) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'No tienes permisos para acceder a este acta'
                        ], 403);
                    }
                    return redirect()->route('actas.index')->withErrors([
                        'error' => 'No tienes permisos para acceder a este acta'
                    ]);
                }
            }
        }

        return $next($request);
    }
}
