<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, string $permission): Response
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

        // Verificar permisos específicos
        if (!$this->hasPermission($user, $permission)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para realizar esta acción'
                ], 403);
            }
            
            return redirect()->route('dashboard')->withErrors([
                'error' => 'No tienes permisos para realizar esta acción'
            ]);
        }

        return $next($request);
    }

    /**
     * Verificar si el usuario tiene el permiso específico
     */
    private function hasPermission($user, string $permission): bool
    {
        $permissions = $this->getUserPermissions($user->rol);
        return in_array($permission, $permissions);
    }

    /**
     * Obtener permisos por rol
     */
    private function getUserPermissions(string $rol): array
    {
        $permissions = [
            'admin' => [
                'users.create',
                'users.read',
                'users.update',
                'users.delete',
                'users.manage',
                'elections.create',
                'elections.read',
                'elections.update',
                'elections.delete',
                'candidates.create',
                'candidates.read',
                'candidates.update',
                'candidates.delete',
                'actas.create',
                'actas.read',
                'actas.update',
                'actas.delete',
                'actas.validate',
                'reports.read',
                'reports.export',
                'dashboard.read',
                'system.manage'
            ],
            'presidente_tse' => [
                'users.read',
                'users.update',
                'elections.read',
                'elections.update',
                'candidates.read',
                'candidates.update',
                'actas.read',
                'actas.validate',
                'reports.read',
                'reports.export',
                'dashboard.read'
            ],
            'user' => [
                'actas.create',
                'actas.read',
                'actas.update',
                'dashboard.read'
            ]
        ];

        return $permissions[$rol] ?? [];
    }
}
