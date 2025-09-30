<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ActaController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rutas de autenticación API
Route::post('/login', [AuthController::class, 'apiLogin']);
Route::post('/logout', [AuthController::class, 'apiLogout'])->middleware('auth:sanctum');

// Rutas protegidas por autenticación
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Dashboard API
    Route::get('/dashboard', [DashboardController::class, 'apiIndex']);
    
    
    // Rutas para gestión de usuarios (solo admin y presidente_tse)
    Route::middleware(['role:admin,presidente_tse'])->group(function () {
        Route::apiResource('users', UserController::class);
        Route::get('/users-stats', [UserController::class, 'stats']);
        Route::get('/users-options', [UserController::class, 'options']);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus']);
        Route::patch('/users/{user}/change-password', [UserController::class, 'changePassword']);
        Route::patch('/users/{user}/assign-mesa', [UserController::class, 'assignToMesa']);
        Route::patch('/users/{user}/unassign-mesa', [UserController::class, 'unassignFromMesa']);
    });

    // Rutas para Elecciones (solo admin y presidente_tse)
    Route::middleware(['role:admin,presidente_tse'])->group(function () {
        Route::apiResource('elections', ElectionController::class);
    });

    // Rutas para Candidatos (solo admin y presidente_tse)
    Route::middleware(['role:admin,presidente_tse'])->group(function () {
        Route::apiResource('candidates', CandidateController::class);
    });

    // Rutas para Actas con protección de propiedad
    Route::middleware(['own.acta'])->group(function () {
        Route::apiResource('actas', ActaController::class);
        Route::get('/actas-search', [ActaController::class, 'apiSearch']);
        Route::post('/actas-search', [ActaController::class, 'apiSearchResults']);
    });
    
    // Rutas para datos geográficos (solo lectura)
    Route::get('/departamentos', function() {
        return response()->json([
            'success' => true,
            'data' => \App\Models\Departamento::with('provincias.municipios.circunscripciones.recintos.mesasSufragio')->get()
        ]);
    });
    
    Route::get('/provincias/{departamento?}', function($departamento = null) {
        $query = \App\Models\Provincia::with('municipios.circunscripciones.recintos.mesasSufragio');
        
        if ($departamento) {
            $query->where('departamento_id', $departamento);
        }
        
        return response()->json([
            'success' => true,
            'data' => $query->get()
        ]);
    });
    
    Route::get('/municipios/{provincia?}', function($provincia = null) {
        $query = \App\Models\Municipio::with('circunscripciones.recintos.mesasSufragio');
        
        if ($provincia) {
            $query->where('provincia_id', $provincia);
        }
        
        return response()->json([
            'success' => true,
            'data' => $query->get()
        ]);
    });
    
    Route::get('/circunscripciones/{municipio?}', function($municipio = null) {
        $query = \App\Models\Circunscripcion::with('recintos.mesasSufragio');
        
        if ($municipio) {
            $query->where('municipio_id', $municipio);
        }
        
        return response()->json([
            'success' => true,
            'data' => $query->get()
        ]);
    });
    
    Route::get('/recintos/{circunscripcion?}', function($circunscripcion = null) {
        $query = \App\Models\Recinto::with('mesasSufragio');
        
        if ($circunscripcion) {
            $query->where('circunscripcion_id', $circunscripcion);
        }
        
        return response()->json([
            'success' => true,
            'data' => $query->get()
        ]);
    });
    
    Route::get('/mesas-sufragio/{recinto?}', function($recinto = null) {
        $query = \App\Models\MesaSufragio::where('activa', true);
        
        if ($recinto) {
            $query->where('recinto_id', $recinto);
        }
        
        return response()->json([
            'success' => true,
            'data' => $query->get()
        ]);
    });
});

// Ruta para obtener información del usuario autenticado
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    $user = $request->user();
    $user->load(['mesa', 'circunscripcion']);
    
    return response()->json([
        'success' => true,
        'data' => $user,
        'message' => 'Usuario obtenido exitosamente'
    ]);
});
