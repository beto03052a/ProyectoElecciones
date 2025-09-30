# 📚 API de Gestión de Usuarios - Documentación

## 🔐 Autenticación

### Login
```http
POST /api/login
Content-Type: application/json

{
    "username": "admin",
    "password": "admin123"
}
```

**Respuesta:**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "Administrador Sistema",
            "username": "admin",
            "rol": "admin",
            "cargo": "Administrador del Sistema",
            "activo": true,
            "mesa": null,
            "circunscripcion": null
        },
        "token": "1|abc123...",
        "token_type": "Bearer"
    },
    "message": "Login exitoso"
}
```

### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

---

## 👥 Gestión de Usuarios

### Listar Usuarios
```http
GET /api/users?page=1&rol=user&activo=true&search=juan
Authorization: Bearer {token}
```

**Parámetros de consulta:**
- `page`: Número de página (paginación)
- `rol`: Filtrar por rol (admin, presidente_tse, user)
- `activo`: Filtrar por estado (true/false)
- `mesa_id`: Filtrar por mesa
- `circunscripcion_id`: Filtrar por circunscripción
- `search`: Búsqueda por nombre, username o cargo

### Crear Usuario
```http
POST /api/users
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Juan Pérez",
    "username": "jperez",
    "password": "user123",
    "rol": "user",
    "cargo": "Presidente de Mesa",
    "mesa_id": 1,
    "circunscripcion_id": 1,
    "activo": true
}
```

### Obtener Usuario
```http
GET /api/users/{id}
Authorization: Bearer {token}
```

### Actualizar Usuario
```http
PUT /api/users/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Juan Pérez Actualizado",
    "username": "jperez",
    "password": "nuevapassword123",
    "rol": "user",
    "cargo": "Secretario de Mesa",
    "mesa_id": 2,
    "circunscripcion_id": 1,
    "activo": true
}
```

### Eliminar Usuario
```http
DELETE /api/users/{id}
Authorization: Bearer {token}
```

---

## 📊 Estadísticas y Opciones

### Estadísticas de Usuarios
```http
GET /api/users-stats
Authorization: Bearer {token}
```

**Respuesta:**
```json
{
    "success": true,
    "data": {
        "total": 50,
        "activos": 45,
        "inactivos": 5,
        "por_rol": {
            "admin": 2,
            "presidente_tse": 1,
            "user": 47
        },
        "con_mesa": 30,
        "sin_mesa": 20
    }
}
```

### Opciones para Formularios
```http
GET /api/users-options
Authorization: Bearer {token}
```

**Respuesta:**
```json
{
    "success": true,
    "data": {
        "roles": [
            {"value": "admin", "label": "Administrador"},
            {"value": "presidente_tse", "label": "Presidente TSE"},
            {"value": "user", "label": "Usuario"}
        ],
        "mesas": [
            {
                "id": 1,
                "label": "Mesa 1 - La Paz",
                "numero_mesa": 1,
                "cantidad_electores": 240
            }
        ],
        "circunscripciones": [
            {
                "id": 1,
                "label": "Centro - La Paz",
                "numero_electores": 150000
            }
        ]
    }
}
```

---

## ⚙️ Operaciones Especiales

### Cambiar Estado (Activar/Desactivar)
```http
PATCH /api/users/{id}/toggle-status
Authorization: Bearer {token}
```

### Cambiar Contraseña
```http
PATCH /api/users/{id}/change-password
Authorization: Bearer {token}
Content-Type: application/json

{
    "password": "nuevapassword123",
    "password_confirmation": "nuevapassword123"
}
```

### Asignar a Mesa
```http
PATCH /api/users/{id}/assign-mesa
Authorization: Bearer {token}
Content-Type: application/json

{
    "mesa_id": 5
}
```

### Desasignar de Mesa
```http
PATCH /api/users/{id}/unassign-mesa
Authorization: Bearer {token}
```

---

## 🗺️ Datos Geográficos

### Departamentos
```http
GET /api/departamentos
Authorization: Bearer {token}
```

### Provincias
```http
GET /api/provincias
GET /api/provincias/{departamento_id}
Authorization: Bearer {token}
```

### Municipios
```http
GET /api/municipios
GET /api/municipios/{provincia_id}
Authorization: Bearer {token}
```

### Circunscripciones
```http
GET /api/circunscripciones
GET /api/circunscripciones/{municipio_id}
Authorization: Bearer {token}
```

### Recintos
```http
GET /api/recintos
GET /api/recintos/{circunscripcion_id}
Authorization: Bearer {token}
```

### Mesas de Sufragio
```http
GET /api/mesas-sufragio
GET /api/mesas-sufragio/{recinto_id}
Authorization: Bearer {token}
```

---

## 🔒 Permisos

### Roles Disponibles:
- **admin**: Acceso completo al sistema
- **presidente_tse**: Acceso a gestión de usuarios y reportes
- **user**: Acceso limitado (solo sus propias actas)

### Middleware de Autorización:
- Las rutas de gestión de usuarios requieren rol `admin` o `presidente_tse`
- Las rutas de datos geográficos son de solo lectura para usuarios autenticados

---

## 🧪 Pruebas

### Comando de Prueba
```bash
php artisan test:user-api --base-url=http://localhost:8000
```

### Usuarios de Prueba
- **admin** / **admin123** - Administrador
- **presidente_tse** / **tse123** - Presidente TSE
- **jperez** / **user123** - Usuario normal

---

## 📝 Notas Importantes

1. **Rate Limiting**: Máximo 5 intentos de login por IP
2. **Validación**: Contraseñas mínimo 8 caracteres
3. **Unicidad**: No se puede asignar la misma mesa a múltiples usuarios
4. **Protección**: No se puede eliminar el último administrador
5. **Sanctum**: Tokens de API con expiración configurable
