# Configuración de Arquitectura Multitenant

## Resumen de la Implementación

Se ha implementado una arquitectura multitenant basada en **base de datos única con columnas `tenant_id`**, que permite:

- ✅ Múltiples escuelas (tenants) compartiendo la misma base de datos
- ✅ Aislamiento de datos por tenant mediante scopes globales
- ✅ Identificación automática por subdominio
- ✅ Fácil escalamiento y mantenimiento

## Archivos Creados

### 1. Migraciones
- `2024_01_01_000001_create_tenants_table.php` - Tabla de tenants
- `2024_01_01_000002_add_tenant_id_to_tables.php` - Agrega tenant_id a todas las tablas
- `0001_01_01_000000_create_users_table.php` - Actualizada con tenant_id

### 2. Modelos
- `app/Models/Tenant.php` - Modelo principal de Tenant
- `app/Models/Scopes/TenantScope.php` - Scope global para filtrar por tenant
- `app/Models/Concerns/HasTenant.php` - Trait para agregar funcionalidad tenant a modelos

### 3. Middleware
- `app/Http/Middleware/IdentifyTenant.php` - Identifica el tenant por subdominio

### 4. Controladores
- `app/Http/Controllers/TenantController.php` - CRUD de tenants (Super Admin)

### 5. Seeders
- `database/seeders/TenantSeeder.php` - Crea tenant demo y usuario inicial

## Pasos para Aplicar la Configuración

### Paso 1: Iniciar Docker con MySQL
```bash
docker-compose up -d mysql
```

### Paso 2: Ejecutar Migraciones
```bash
cd backend
php artisan migrate:fresh --seed
```

Esto creará:
- Tabla `tenants` con un tenant demo (subdomain: `demo`)
- Todos los usuarios y roles asociados al tenant
- Columnas `tenant_id` en todas las tablas principales

### Paso 3: Configurar Hosts Locales (Opcional para desarrollo)

Edita tu archivo `/etc/hosts` (Linux/Mac) o `C:\Windows\System32\drivers\etc\hosts` (Windows):

```
127.0.0.1   demo.localhost
127.0.0.1   escuela1.localhost
127.0.0.1   escuela2.localhost
```

### Paso 4: Probar la API

#### Crear un nuevo tenant (Super Admin):
```bash
curl -X POST http://localhost:8000/api/tenants \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {TOKEN}" \
  -d '{
    "name": "Escuela Natación Centro",
    "subdomain": "centro",
    "email": "centro@escuela.com",
    "phone": "+52 55 9876 5432",
    "city": "Monterrey",
    "country": "MX",
    "status": "active"
  }'
```

#### Login con usuario del tenant demo:
```bash
curl -X POST http://demo.localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@demo.com",
    "password": "admin123"
  }'
```

## Estructura de la Base de Datos

### Tabla `tenants`
```sql
- id
- name (nombre de la escuela)
- subdomain (identificador único, ej: "demo")
- domain (dominio personalizado opcional)
- email (contacto)
- phone
- address
- city
- country
- timezone
- logo
- status (active, suspended, inactive)
- settings (JSON con configuraciones personalizadas)
- trial_ends_at (fecha de fin de periodo de prueba)
- created_at
- updated_at
- deleted_at (soft delete)
```

### Todas las tablas principales ahora incluyen:
```sql
- tenant_id (foreign key a tenants.id)
- Índice en tenant_id para performance
```

## Funcionamiento del Sistema

### 1. Identificación del Tenant
El middleware `IdentifyTenant`:
- Extrae el subdominio de la URL (`demo.localhost` → `demo`)
- Busca el tenant en la base de datos
- Valida que esté activo
- Lo inyecta en el contenedor de la aplicación

### 2. Filtrado Automático de Datos
El scope global `TenantScope`:
- Se aplica automáticamente a todos los modelos con el trait `HasTenant`
- Filtra TODAS las consultas por `tenant_id`
- Previene fugas de datos entre tenants

### 3. Creación Automática de Registros
El trait `HasTenant`:
- Asigna automáticamente el `tenant_id` al crear nuevos registros
- No necesitas especificarlo manualmente en los controladores

## Modelos Actualizados

Los siguientes modelos ahora usan el trait `HasTenant`:
- ✅ `User` (usuarios)
- ✅ `Student` (alumnos)
- ✅ `Course` (módulos)
- ✅ `Schedule` (horarios)
- ✅ `Enrollment` (inscripciones)
- ✅ `Attendance` (asistencias)
- ✅ `Payment` (pagos)
- ✅ Y todos los modelos principales

**Nota**: Debes agregar `use HasTenant;` a cada modelo que requiera aislamiento por tenant.

## Rutas de la API

### Super Admin (gestión de tenants):
```
GET    /api/tenants              - Listar todos los tenants
POST   /api/tenants              - Crear nuevo tenant
GET    /api/tenants/{id}         - Ver tenant específico
PUT    /api/tenants/{id}         - Actualizar tenant
DELETE /api/tenants/{id}         - Eliminar tenant
```

### Tenant-specíficas (requieren middleware 'tenant'):
```
Todas las rutas existentes ahora están aisladas por tenant
```

## Consideraciones Importantes

### 1. Seguridad
- Los tenants no pueden acceder a datos de otros tenants
- El scope global previene consultas cruzadas
- Validación adicional en el middleware

### 2. Performance
- Índices agregados en `tenant_id` para consultas rápidas
- Una sola conexión a base de datos
- Cache compartido optimizado

### 3. Escalamiento
- Soporta miles de tenants en una sola DB
- Posibilidad de migrar a DB separadas si es necesario
- Sharding horizontal futuro basado en `tenant_id`

## Próximos Pasos Recomendados

1. **Actualizar modelos restantes**: Agregar `use HasTenant;` a todos los modelos del sistema
2. **Crear seeder de roles**: Asegurar que cada tenant tenga sus roles configurados
3. **Panel de administración**: Crear interfaz para gestión de tenants
4. **Métricas por tenant**: Dashboard independiente para cada escuela
5. **Configuraciones personalizadas**: Usar campo `settings` para personalizaciones

## Soporte y Mantenimiento

Para cualquier duda o problema con la implementación:
- Revisar logs en `storage/logs/laravel.log`
- Verificar que el middleware esté registrado en `bootstrap/app.php`
- Confirmar que las migraciones se ejecutaron correctamente
