# Contrato de API - Inventory API

## Base URL
```
http://127.0.0.1:8000/api
```

## CORS Configurado
- **Orígenes permitidos**: `http://localhost:5173`, `http://localhost:3000`, `http://127.0.0.1:5173`, `http://127.0.0.1:3000`
- **Métodos permitidos**: `GET`, `POST`, `PUT`, `DELETE`, `PATCH`, `OPTIONS`
- **Headers permitidos**: `Content-Type`, `Authorization`, `Accept`, `X-Requested-With`
- **Credentials**: `true` (permite cookies y headers de autenticación)

## Autenticación (Sanctum)

### Login
**POST** `/api/login`

**Body (JSON)**:
```json
{
  "email": "admin@example.com",  // O "username": "admin"
  "password": "0000"
}
```

**Respuesta exitosa (200)**:
```json
{
  "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "Administrador",
    "email": "admin@example.com",
    "username": "admin",
    "role": "Administrador",
    "pin": "0000",
    "avatar": null,
    "collaborator_id": null,
    "created_at": "2026-02-02T13:56:36.000000Z",
    "updated_at": "2026-02-02T13:56:36.000000Z"
  }
}
```

**Respuesta error (401)**:
```json
{
  "message": "Invalid credentials"
}
```

### Obtener Usuario Actual
**GET** `/api/user`

**Headers requeridos**:
```
Authorization: Bearer <token>
```

**Respuesta (200)**:
```json
{
  "id": 1,
  "name": "Administrador",
  "email": "admin@example.com",
  "username": "admin",
  "role": "Administrador",
  "pin": "0000",
  "avatar": null,
  "collaborator_id": null,
  "collaborator": null,
  "created_at": "2026-02-02T13:56:36.000000Z",
  "updated_at": "2026-02-02T13:56:36.000000Z"
}
```

**Respuesta error (401)**:
```json
{
  "message": "Unauthenticated."
}
```

### Logout
**POST** `/api/logout`

**Headers requeridos**:
```
Authorization: Bearer <token>
```

**Respuesta (200)**:
```json
{
  "message": "Logged out"
}
```

## Formato de Datos

### ⚠️ IMPORTANTE: Snake Case
**La API espera y devuelve todos los datos en formato `snake_case` (guiones bajos).**

**Ejemplos**:
- `first_name` (no `firstName`)
- `company_id` (no `companyId`)
- `serial_number` (no `serialNumber`)
- `created_at` (no `createdAt`)

## Endpoints CRUD

Todos los endpoints CRUD requieren el header `Authorization: Bearer <token>`.

### Equipos (Equipment)

**Listar**: `GET /api/equipment`
- Query params opcionales: `page`, `per_page`
- Respuesta: Lista paginada de equipos

**Por compañía**: `GET /api/companies/{companyId}/equipment`

**Crear**: `POST /api/equipment`
```json
{
  "company_id": 1,
  "site_id": 1,
  "assigned_to": 5,
  "type": "Laptop",
  "brand": "Dell",
  "model": "XPS 13",
  "serial_number": "ABC123",
  "status": "Activo",
  "location": "Oficina 1",
  "purchase_date": "2024-01-10",
  "processor": "i7",
  "ram": "16GB",
  "storage": "512GB SSD",
  "os": "Windows 11",
  "peripheral_type": null
}
```

**Ver uno**: `GET /api/equipment/{id}`

**Actualizar**: `PUT /api/equipment/{id}`

**Eliminar**: `DELETE /api/equipment/{id}`

### Colaboradores (Collaborators)

**Listar**: `GET /api/collaborators`

**Por compañía**: `GET /api/companies/{companyId}/collaborators`

**Crear**: `POST /api/collaborators`
```json
{
  "company_id": 1,
  "site_id": 1,
  "first_name": "Juan",
  "last_name": "Pérez",
  "email": "juan@example.com",
  "area": "IT",
  "cargo": "Desarrollador",
  "sex": "Male",
  "is_active": true
}
```

**Ver uno**: `GET /api/collaborators/{id}`

**Actualizar**: `PUT /api/collaborators/{id}`

**Eliminar**: `DELETE /api/collaborators/{id}`

### Licencias (Licenses)

**Listar**: `GET /api/licenses`

**Por compañía**: `GET /api/companies/{companyId}/licenses`

**Crear**: `POST /api/licenses`
```json
{
  "company_id": 1,
  "name": "Microsoft Office 365",
  "key": "XXXXX-XXXXX-XXXXX",
  "vendor": "Microsoft",
  "start_date": "2024-01-01",
  "expiration_date": "2025-01-01",
  "type": "Suscripción",
  "total_slots": 10
}
```

**Ver uno**: `GET /api/licenses/{id}` — devuelve la licencia con `company`, `collaborators` y `equipment`.

**Actualizar**: `PUT` o `PATCH` `/api/licenses/{id}`

- **Asignación de colaboradores y equipos**
  - Campos: **`collaborator_ids`** (colaboradores) y **`equipment_ids`** (equipos).
  - Valores: **arrays de IDs numéricos**, ej: `[1, 2, 5]`.
  - Si **no envías** `collaborator_ids` o `equipment_ids`, las asignaciones actuales **se mantienen** (no se borran).
  - Si envías `collaborator_ids: []` o `equipment_ids: []`, se **quitan** todas las asignaciones de ese tipo.
- **Fechas**
  - Campos: **`start_date`** y **`expiration_date`**.
  - Formato aceptado: **YYYY-MM-DD** (o cualquier fecha que PHP acepte, ej. ISO 8601).
  - Si **no envías** una de las dos, **se conserva** el valor que ya tiene la licencia en BD (no se sobrescribe ni se pone null).
- **Respuesta**: objeto licencia **completo** actualizado, con `company`, `collaborators` y `equipment`. Las fechas vienen en formato ISO 8601 con hora (ej. `"2024-01-01T00:00:00.000000Z"`).

**Eliminar**: `DELETE /api/licenses/{id}`

### Mantenimientos (Maintenance)

**Listar**: `GET /api/maintenance`

**Crear**: `POST /api/maintenance`
```json
{
  "company_id": 1,
  "equipment_id": 1,
  "date": "2026-02-02",
  "title": "Reparación de pantalla",
  "description": "Pantalla rota, requiere reemplazo",
  "severity": "Severe",
  "status": "Open",
  "technician": "Juan Pérez",
  "resolution_details": null,
  "resolution_date": null,
  "delivery_status": null,
  "attachments": []
}
```

**Ver uno**: `GET /api/maintenance/{id}`

**Actualizar**: `PUT /api/maintenance/{id}`

**Eliminar**: `DELETE /api/maintenance/{id}`

### Credenciales (Credentials)

**Listar**: `GET /api/credentials`

**Crear**: `POST /api/credentials`
```json
{
  "company_id": 1,
  "service": "GitHub",
  "username": "usuario@example.com",
  "password": "password123",
  "description": "Cuenta de GitHub para repositorios",
  "collaborator_id": 1,
  "equipment_id": null
}
```

**Ver uno**: `GET /api/credentials/{id}`

**Actualizar**: `PUT /api/credentials/{id}`

**Eliminar**: `DELETE /api/credentials/{id}`

### Usuarios del Sistema (Users)

**Listar**: `GET /api/users`

**Crear**: `POST /api/users`
```json
{
  "name": "Nuevo Usuario",
  "email": "nuevo@example.com",
  "password": "password123",
  "username": "nuevo_user",
  "role": "Consultor",
  "pin": "1234",
  "collaborator_id": null,
  "avatar": null
}
```

**Ver uno**: `GET /api/users/{id}`

**Actualizar**: `PUT /api/users/{id}`

**Eliminar**: `DELETE /api/users/{id}`

## Manejo de Errores

### Error 401 (No autenticado)
Cuando el token es inválido o expiró, la API devuelve:
```json
{
  "message": "Unauthenticated."
}
```
**Status Code**: `401`

### Error 422 (Validación)
Cuando los datos enviados no pasan la validación:
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```
**Status Code**: `422`

### Error 404 (No encontrado)
Cuando el recurso no existe:
```json
{
  "message": "No query results for model [App\\Models\\Equipment] 123"
}
```
**Status Code**: `404`

### Error 500 (Error del servidor)
```json
{
  "message": "Server Error"
}
```
**Status Code**: `500`

## Respuestas Paginadas

Los endpoints de listado devuelven respuestas paginadas:
```json
{
  "data": [...],
  "links": {
    "first": "http://127.0.0.1:8000/api/equipment?page=1",
    "last": "http://127.0.0.1:8000/api/equipment?page=10",
    "prev": null,
    "next": "http://127.0.0.1:8000/api/equipment?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 10,
    "path": "http://127.0.0.1:8000/api/equipment",
    "per_page": 15,
    "to": 15,
    "total": 150
  }
}
```

## Usuario de Prueba

- **Email**: `admin@example.com`
- **Username**: `admin`
- **Password**: `0000`
- **Role**: `Administrador`

## Qué revisar si no te deja entrar

1. **Backend en marcha**
   - API corriendo en el puerto **8000** (ej: `php artisan serve --host=0.0.0.0 --port=8000` o `composer run serve`).
   - Ruta **POST /api/login** disponible (ej: `http://localhost:8000/api/login`).

2. **Usuario en la base de datos**
   - Debe existir un usuario con **username** `admin` y **password** `0000` (o el que tengas configurado).
   - Si no lo has creado: `php artisan db:seed` (o `php artisan migrate:fresh --seed`).

3. **Formato que espera la API**
   - La API acepta **username + password** o **email + password**.
   - **Con username:** `{ "username": "admin", "password": "0000" }`.
   - **Con email:** `{ "email": "admin@example.com", "password": "0000" }`.
   - Si el front envía `email: "admin"`, falla porque "admin" no es un email válido; en ese caso el front debe enviar `username: "admin"` o un email válido como `admin@example.com`.

4. **Si sigue fallando**
   - Abre la consola del navegador (F12 → pestaña **Red/Network**).
   - Intenta entrar y revisa la petición a **/api/login**:
     - **Código de estado** (200, 401, 422, 500, etc.).
     - **Cuerpo de la respuesta** (JSON con `message`, `errors`, etc.).
   - Con eso se puede ver si el error es credenciales, validación, CORS o servidor.

## Notas Importantes

1. **Todas las fechas** deben enviarse en formato `YYYY-MM-DD` (ISO 8601)
2. **Todos los timestamps** se devuelven en formato ISO 8601 con timezone
3. **Los campos nullable** pueden enviarse como `null` o omitirse
4. **Las relaciones** se cargan automáticamente en algunos endpoints (ej: `equipment` incluye `company`, `site`, `assignee`)
5. **El token de Sanctum** no expira por defecto (configurable en `config/sanctum.php`)
