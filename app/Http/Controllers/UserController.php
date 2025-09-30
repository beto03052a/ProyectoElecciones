<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MesaSufragio;
use App\Models\Circunscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with(['mesa', 'circunscripcion']);

        // Filtros de búsqueda
        if ($request->filled('rol')) {
            $query->where('rol', $request->rol);
        }

        if ($request->filled('activo')) {
            $query->where('activo', $request->boolean('activo'));
        }

        if ($request->filled('mesa_id')) {
            $query->where('mesa_id', $request->mesa_id);
        }

        if ($request->filled('circunscripcion_id')) {
            $query->where('circunscripcion_id', $request->circunscripcion_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('cargo', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $users,
            'message' => 'Usuarios obtenidos exitosamente'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8',
            'rol' => 'required|string|in:admin,presidente_tse,user',
            'cargo' => 'nullable|string|max:255',
            'mesa_id' => 'nullable|exists:mesas_sufragio,id',
            'circunscripcion_id' => 'nullable|exists:circunscripciones,id',
            'activo' => 'boolean'
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => $request->password, // Se hashea automáticamente en el modelo
            'rol' => $request->rol,
            'cargo' => $request->cargo,
            'mesa_id' => $request->mesa_id,
            'circunscripcion_id' => $request->circunscripcion_id,
            'activo' => $request->boolean('activo', true)
        ]);

        $user->load(['mesa', 'circunscripcion']);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Usuario creado exitosamente'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load(['mesa', 'circunscripcion']);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Usuario obtenido exitosamente'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id)
            ],
            'password' => 'nullable|string|min:8',
            'rol' => 'required|string|in:admin,presidente_tse,user',
            'cargo' => 'nullable|string|max:255',
            'mesa_id' => 'nullable|exists:mesas_sufragio,id',
            'circunscripcion_id' => 'nullable|exists:circunscripciones,id',
            'activo' => 'boolean'
        ]);

        $updateData = [
            'name' => $request->name,
            'username' => $request->username,
            'rol' => $request->rol,
            'cargo' => $request->cargo,
            'mesa_id' => $request->mesa_id,
            'circunscripcion_id' => $request->circunscripcion_id,
            'activo' => $request->boolean('activo', true)
        ];

        // Solo actualizar password si se proporciona
        if ($request->filled('password')) {
            $updateData['password'] = $request->password;
        }

        $user->update($updateData);
        $user->load(['mesa', 'circunscripcion']);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Usuario actualizado exitosamente'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Verificar que no sea el último admin
        if ($user->isAdmin() && User::where('rol', 'admin')->count() <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar el último administrador del sistema'
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado exitosamente'
        ]);
    }

    /**
     * Obtener estadísticas de usuarios
     */
    public function stats()
    {
        $stats = [
            'total' => User::count(),
            'activos' => User::where('activo', true)->count(),
            'inactivos' => User::where('activo', false)->count(),
            'por_rol' => User::selectRaw('rol, COUNT(*) as count')
                ->groupBy('rol')
                ->pluck('count', 'rol'),
            'con_mesa' => User::whereNotNull('mesa_id')->count(),
            'sin_mesa' => User::whereNull('mesa_id')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
            'message' => 'Estadísticas obtenidas exitosamente'
        ]);
    }

    /**
     * Obtener opciones para formularios
     */
    public function options()
    {
        $options = [
            'roles' => [
                ['value' => 'admin', 'label' => 'Administrador'],
                ['value' => 'presidente_tse', 'label' => 'Presidente TSE'],
                ['value' => 'user', 'label' => 'Usuario']
            ],
            'mesas' => MesaSufragio::where('activa', true)
                ->select('id', 'numero_mesa', 'cantidad_electores')
                ->with('recinto.circunscripcion.municipio.provincia.departamento')
                ->get()
                ->map(function($mesa) {
                    return [
                        'id' => $mesa->id,
                        'label' => "Mesa {$mesa->numero_mesa} - {$mesa->recinto->circunscripcion->municipio->provincia->departamento->nombre}",
                        'numero_mesa' => $mesa->numero_mesa,
                        'cantidad_electores' => $mesa->cantidad_electores
                    ];
                }),
            'circunscripciones' => Circunscripcion::where('activo', true)
                ->with('municipio.provincia.departamento')
                ->get()
                ->map(function($circunscripcion) {
                    return [
                        'id' => $circunscripcion->id,
                        'label' => "{$circunscripcion->nombre} - {$circunscripcion->municipio->provincia->departamento->nombre}",
                        'numero_electores' => $circunscripcion->numero_electores
                    ];
                })
        ];

        return response()->json([
            'success' => true,
            'data' => $options,
            'message' => 'Opciones obtenidas exitosamente'
        ]);
    }

    /**
     * Cambiar estado activo/inactivo de usuario
     */
    public function toggleStatus(User $user)
    {
        $user->update(['activo' => !$user->activo]);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => $user->activo ? 'Usuario activado exitosamente' : 'Usuario desactivado exitosamente'
        ]);
    }

    /**
     * Cambiar contraseña de usuario
     */
    public function changePassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8'
        ]);

        $user->update(['password' => $request->password]);

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada exitosamente'
        ]);
    }

    /**
     * Asignar usuario a mesa
     */
    public function assignToMesa(Request $request, User $user)
    {
        $request->validate([
            'mesa_id' => 'required|exists:mesas_sufragio,id'
        ]);

        // Verificar que la mesa no esté ya asignada a otro usuario
        $existingUser = User::where('mesa_id', $request->mesa_id)
            ->where('id', '!=', $user->id)
            ->first();

        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'Esta mesa ya está asignada a otro usuario'
            ], 422);
        }

        $user->update(['mesa_id' => $request->mesa_id]);
        $user->load(['mesa']);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Usuario asignado a mesa exitosamente'
        ]);
    }

    /**
     * Desasignar usuario de mesa
     */
    public function unassignFromMesa(User $user)
    {
        $user->update(['mesa_id' => null]);
        $user->load(['mesa']);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => 'Usuario desasignado de mesa exitosamente'
        ]);
    }
}
