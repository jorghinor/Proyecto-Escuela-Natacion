# Sistema de Gestion Escuela de Natacion

## Requisitos
 - Docker y Docker Compose
 - PHP 8.2+, Composer
 - Node.js 18+

## Configuracion rapida
1. Levanta MySQL:
   - `docker compose up -d`
2. Backend (Laravel):
   - `cd backend`
   - `php artisan migrate`
   - `php artisan db:seed`
   - `php artisan serve`
3. Frontend (Quasar):
   - `cd frontend`
   - `npm install`
   - `npm run dev`

## Servicios
 - MySQL: `localhost:3307` (db: `escuela_natacion`, user: `escuela`, pass: `escuela123`)
 - phpMyAdmin: `http://localhost:8081`

## Credenciales iniciales (API)
 - Admin: `admin@escuela.com` / `Admin123*`
 - Recepcionista: `recepcion@escuela.com` / `Admin123*`

## Reportes exportables
Rutas (requieren Admin + JWT):
 - `GET /api/reportes/ingresos.xlsx` / `.pdf`
 - `GET /api/reportes/asistencia-por-alumno.xlsx` / `.pdf` (param `alumno_id`)
 - `GET /api/reportes/ocupacion-horarios.xlsx` / `.pdf`
 - `GET /api/reportes/modulos.xlsx` / `.pdf`
 - `GET /api/reportes/rendimiento-recepcionista.xlsx` / `.pdf`

## Dashboard
 - `GET /api/dashboard/resumen`

## Auditoria
Se registra automaticamente cualquier POST/PUT/PATCH/DELETE autenticado en la tabla `auditoria`.
Endpoints:
 - `GET /api/auditoria`
 - `GET /api/auditoria/{id}`

## Backup automatico
 - Comando: `php artisan backup:database`
 - Programado: diario a las 02:00 (ver `routes/console.php`)
 - Requiere `mysqldump` disponible en el sistema

## HTTPS
 - `FORCE_HTTPS=true` en `.env` para forzar esquema https en produccion.

## Notas
 - La base usa nombres de campos en espanol.
 - La vista `vista_ocupacion_horarios` y el trigger `tr_descontar_clase` se crean via migraciones.
