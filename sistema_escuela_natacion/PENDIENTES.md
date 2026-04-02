# Pendientes del Proyecto

Este documento resume lo que falta implementar segun los requisitos funcionales.

## Backend (Laravel)
Implementado (API basica):
 - Autenticacion JWT (login, refresh, logout, me).
 - Gestion de usuarios, roles y permisos (Admin/Recepcionista).
 - CRUD de alumnos.
 - CRUD de modulos.
 - CRUD de horarios.
 - CRUD de profesores y ayudantes.
 - Inscripciones (asignacion de modulo/horario/profesor, fechas, estado, calendario).
 - Asistencias (marcado diario y alertas por faltas acumuladas).
 - Pagos y recibos (pendiente/parcial/completado) con filtros basicos.
 - Alertas (listado y resolucion).
 - Reportes basicos en JSON (ingresos, asistencia, ocupacion, modulos, rendimiento).

Pendiente:
 - Reportes exportables (PDF/Excel). (Implementado)
 - Dashboard de indicadores. (Implementado)
 - Auditoria de acciones (exponer en endpoints). (Implementado)
 - Backup automatizado (tarea programada). (Implementado)
 - Configuracion de HTTPS y seguridad basica. (Implementado)

## Frontend (Quasar)
Implementado (baseline):
 - Pantalla de login.
 - Menu principal con rutas.
 - Pantallas CRUD basicas (usuarios, alumnos, modulos, horarios, profesores, ayudantes).
 - Flujo basico de inscripciones, asistencias y pagos.
 - Vistas de reportes con links de descarga PDF/Excel.
 - Dashboard basico (metricas + ocupacion).

Pendiente:
 - Formularios completos con validaciones y filtros avanzados. (En progreso: validaciones + filtros ya en usuarios, alumnos, modulos, horarios, profesores, ayudantes, alertas, reportes, inscripciones, asistencias y pagos)
 - Tablas con paginacion/orden desde API. (Implementado)
 - Vistas de recibos y detalle por alumno. (Implementado)
 - Dashboards visuales. (Implementado)

## Integraciones y operacion
 - Configuracion de envio WhatsApp (si se decide proveedor).
 - Acceso opcional para padres (si se confirma alcance).
 - Despliegue en nube con CI/CD.
 - Monitoreo y logs.
