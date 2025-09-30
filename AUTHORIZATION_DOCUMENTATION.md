# 🔒 Sistema de Autorización - Documentación

## 📋 **RESUMEN DEL SISTEMA**

El sistema implementa un control de acceso basado en roles con tres niveles de autorización:

- **👑 Admin**: Acceso completo al sistema
- **🏛️ Presidente TSE**: Gestión de usuarios, elecciones y reportes
- **👤 User**: Acceso limitado a sus propias actas y dashboard

---

## 🛡️ **MIDDLEWARES IMPLEMENTADOS**

### 1. **RoleMiddleware**
Verifica que el usuario tenga uno de los roles especificados.

**Uso:**
```php
Route::middleware(['role:admin,presidente_tse'])->group(function () {
    // Rutas solo para admin y presidente_tse
});
```

**Parámetros:**
- `admin`: Solo administradores
- `presidente_tse`: Solo presidente TSE
- `user`: Solo usuarios normales
- `admin,presidente_tse`: Admin O presidente TSE

### 2. **PermissionMiddleware**
Verifica permisos específicos del usuario.

**Uso:**
```php
Route::middleware(['permission:users.create'])->group(function () {
    // Rutas que requieren permiso específico
});
```

### 3. **OwnActaMiddleware**
Verifica que los usuarios normales solo accedan a sus propias actas.

**Uso:**
```php
Route::middleware(['own.acta'])->group(function () {
    // Rutas de actas con protección de propiedad
});
```

---

## 🔐 **PERMISOS POR ROL**

### **👑 Admin**
```php
[
    'users.create', 'users.read', 'users.update', 'users.delete', 'users.manage',
    'elections.create', 'elections.read', 'elections.update', 'elections.delete',
    'candidates.create', 'candidates.read', 'candidates.update', 'candidates.delete',
    'actas.create', 'actas.read', 'actas.update', 'actas.delete', 'actas.validate',
    'reports.read', 'reports.export',
    'dashboard.read',
    'system.manage'
]
```

### **🏛️ Presidente TSE**
```php
[
    'users.read', 'users.update',
    'elections.read', 'elections.update',
    'candidates.read', 'candidates.update',
    'actas.read', 'actas.validate',
    'reports.read', 'reports.export',
    'dashboard.read'
]
```

### **👤 User**
```php
[
    'actas.create', 'actas.read', 'actas.update',
    'dashboard.read'
]
```

---

## 🛣️ **PROTECCIÓN DE RUTAS**

### **Rutas Web (routes/web.php)**

```php
// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    
    // Dashboard (todos los usuarios autenticados)
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Gestión de usuarios (solo admin y presidente_tse)
    Route::middleware(['role:admin,presidente_tse'])->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/users-stats', [UserController::class, 'stats']);
        // ... más rutas de usuarios
    });
    
    // Elecciones (solo admin y presidente_tse)
    Route::middleware(['role:admin,presidente_tse'])->group(function () {
        Route::resource('elections', ElectionController::class);
    });
    
    // Candidatos (solo admin y presidente_tse)
    Route::middleware(['role:admin,presidente_tse'])->group(function () {
        Route::resource('candidates', CandidateController::class);
    });
    
    // Mesas (solo admin y presidente_tse)
    Route::middleware(['role:admin,presidente_tse'])->group(function () {
        Route::resource('mesas', MesaController::class);
    });
    
    // Actas con protección de propiedad
    Route::middleware(['own.acta'])->group(function () {
        Route::resource('actas', ActaController::class);
        Route::get('/actas-search', [ActaController::class, 'search']);
        Route::post('/actas-search', [ActaController::class, 'searchResults']);
    });
});
```

### **Rutas API (routes/api.php)**

```php
// Rutas protegidas por Sanctum
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Dashboard API (todos los usuarios autenticados)
    Route::get('/dashboard', [DashboardController::class, 'apiIndex']);
    
    // Gestión de usuarios (solo admin y presidente_tse)
    Route::middleware(['role:admin,presidente_tse'])->group(function () {
        Route::apiResource('users', UserController::class);
        Route::get('/users-stats', [UserController::class, 'stats']);
        // ... más rutas de usuarios
    });
    
    // Datos geográficos (solo lectura para usuarios autenticados)
    Route::get('/departamentos', function() { /* ... */ });
    Route::get('/provincias/{departamento?}', function($departamento = null) { /* ... */ });
    // ... más rutas geográficas
});
```

---

## 🔍 **VALIDACIONES IMPLEMENTADAS**

### **Autenticación**
- ✅ Verificación de usuario autenticado
- ✅ Verificación de usuario activo
- ✅ Logout automático si usuario inactivo

### **Autorización**
- ✅ Verificación de roles permitidos
- ✅ Verificación de permisos específicos
- ✅ Protección de propiedad de actas

### **Respuestas**
- ✅ Respuestas JSON para APIs
- ✅ Redirecciones para rutas web
- ✅ Mensajes de error descriptivos

---

## 🧪 **PRUEBAS**

### **Comando de Prueba**
```bash
php artisan test:authorization --base-url=http://localhost:8000
```

### **Casos de Prueba**
1. **Sin autenticación**: Debe ser bloqueado
2. **Usuario normal**: Solo dashboard, actas propias, datos geográficos
3. **Presidente TSE**: + gestión de usuarios, elecciones, candidatos
4. **Admin**: Acceso completo al sistema

---

## 📝 **CONFIGURACIÓN**

### **Registro de Middlewares (bootstrap/app.php)**
```php
$middleware->alias([
    'role' => \App\Http\Middleware\RoleMiddleware::class,
    'permission' => \App\Http\Middleware\PermissionMiddleware::class,
    'own.acta' => \App\Http\Middleware\OwnActaMiddleware::class,
]);
```

### **Modelo User**
```php
// Métodos de verificación de roles
public function isAdmin(): bool
public function isPresidenteTSE(): bool
public function isActive(): bool
```

---

## 🚨 **SEGURIDAD**

### **Protecciones Implementadas**
- ✅ Rate limiting en login (5 intentos por IP)
- ✅ Tokens Sanctum con expiración
- ✅ Validación de usuarios activos
- ✅ Protección CSRF en rutas web
- ✅ Validación de entrada en todos los endpoints

### **Buenas Prácticas**
- ✅ Principio de menor privilegio
- ✅ Separación de responsabilidades por rol
- ✅ Validación en múltiples capas
- ✅ Logs de acceso y errores
- ✅ Respuestas consistentes

---

## 🔧 **MANTENIMIENTO**

### **Agregar Nuevo Rol**
1. Actualizar `RoleMiddleware` con nuevo rol
2. Actualizar `PermissionMiddleware` con permisos del rol
3. Actualizar rutas con nuevo rol
4. Actualizar documentación

### **Agregar Nuevo Permiso**
1. Agregar permiso en `PermissionMiddleware`
2. Asignar permiso a roles correspondientes
3. Usar en rutas con `permission:nombre_permiso`
4. Actualizar documentación

### **Modificar Protección de Actas**
1. Actualizar `OwnActaMiddleware`
2. Ajustar lógica de verificación
3. Probar con diferentes roles
4. Actualizar documentación
