<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\AyudantesController;
use App\Http\Controllers\AlumnosController;
use App\Http\Controllers\AlertasController;
use App\Http\Controllers\AsistenciasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HorariosController;
use App\Http\Controllers\InscripcionesController;
use App\Http\Controllers\ModulosController;
use App\Http\Controllers\PagosController;
use App\Http\Controllers\ProfesoresController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Rutas de la Landing Page (Públicas)
Route::post('/landing/contacto', [LandingController::class, 'contacto']);
Route::post('/landing/suscribirse', [LandingController::class, 'suscribirse']);

// Rutas de Autenticación
Route::prefix('auth')->middleware(['tenant'])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('auth:api');
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:api');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
});

// Gestión de tenants (Super Admin)
Route::middleware(['auth:api'])->group(function () {
    Route::prefix('tenants')->group(function () {
        Route::get('/', [TenantController::class, 'index']);
        Route::get('/{tenant}', [TenantController::class, 'show']);
        Route::post('/', [TenantController::class, 'store']);
        Route::put('/{tenant}', [TenantController::class, 'update']);
        Route::delete('/{tenant}', [TenantController::class, 'destroy']);
    });
});

// Rutas protegidas por tenant y rol
Route::middleware(['auth:api', 'tenant', 'audit'])->group(function () {

    Route::middleware(['role:Administrador'])->group(function () {
        Route::get('/roles', [RolesController::class, 'index']);
        Route::apiResource('/usuarios', UsuariosController::class);
        Route::get('/auditoria', [AuditoriaController::class, 'index']);
        Route::get('/auditoria/{id}', [AuditoriaController::class, 'show']);

        // Rutas Administrativas de la Landing
        Route::get('/admin/landing/contactos', [LandingController::class, 'getContactos']);
        Route::get('/admin/landing/suscripciones', [LandingController::class, 'getSuscripciones']);

        Route::prefix('reportes')->group(function () {
            Route::get('/ingresos', [ReportesController::class, 'ingresos']);
            Route::get('/ingresos.xlsx', [ReportesController::class, 'ingresosExcel']);
            Route::get('/ingresos.pdf', [ReportesController::class, 'ingresosPdf']);
            Route::get('/rendimiento-recepcionista', [ReportesController::class, 'rendimientoRecepcionista']);
            Route::get('/rendimiento-recepcionista.xlsx', [ReportesController::class, 'rendimientoExcel']);
            Route::get('/rendimiento-recepcionista.pdf', [ReportesController::class, 'rendimientoPdf']);
        });

        Route::apiResource('modulos', ModulosController::class)->except(['index', 'show']);
        Route::apiResource('horarios', HorariosController::class)->except(['index', 'show']);
        Route::apiResource('profesores', ProfesoresController::class)->except(['index', 'show']);
        Route::apiResource('ayudantes', AyudantesController::class)->except(['index', 'show']);
        Route::delete('/alumnos/{id}', [AlumnosController::class, 'destroy']);
        Route::put('/alumnos/{id}', [AlumnosController::class, 'update']);
        Route::patch('/alumnos/{id}', [AlumnosController::class, 'update']);
    });

    Route::middleware(['role:Administrador,Recepcionista'])->group(function () {
        Route::get('/dashboard/resumen', [DashboardController::class, 'resumen']);
        Route::get('/alumnos', [AlumnosController::class, 'index']);
        Route::get('/alumnos/{id}', [AlumnosController::class, 'show']);
        Route::get('/alumnos/{id}/detalle', [AlumnosController::class, 'detalle']);
        Route::get('/alumnos/{id}/resumen-semanal.pdf', [AlumnosController::class, 'resumenSemanalPdf']);
        Route::get('/alumnos/{id}/resumen-semanal.xlsx', [AlumnosController::class, 'resumenSemanalExcel']);
        Route::post('/alumnos', [AlumnosController::class, 'store']);

        Route::prefix('reportes')->group(function () {
            Route::get('/asistencia-por-alumno', [ReportesController::class, 'asistenciaPorAlumno']);
            Route::get('/asistencia-por-alumno.xlsx', [ReportesController::class, 'asistenciaExcel']);
            Route::get('/asistencia-por-alumno.pdf', [ReportesController::class, 'asistenciaPdf']);
            Route::get('/ocupacion-horarios', [ReportesController::class, 'ocupacionHorarios']);
            Route::get('/ocupacion-horarios.xlsx', [ReportesController::class, 'ocupacionExcel']);
            Route::get('/ocupacion-horarios.pdf', [ReportesController::class, 'ocupacionPdf']);
            Route::get('/modulos', [ReportesController::class, 'modulosActivosTerminados']);
            Route::get('/modulos.xlsx', [ReportesController::class, 'modulosExcel']);
            Route::get('/modulos.pdf', [ReportesController::class, 'modulosPdf']);
            Route::get('/alumnos.xlsx', [ReportesController::class, 'alumnosExcel']);
            Route::get('/alumnos.pdf', [ReportesController::class, 'alumnosPdf']);
            Route::get('/profesores.xlsx', [ReportesController::class, 'profesoresExcel']);
            Route::get('/profesores.pdf', [ReportesController::class, 'profesoresPdf']);
            Route::get('/ayudantes.xlsx', [ReportesController::class, 'ayudantesExcel']);
            Route::get('/ayudantes.pdf', [ReportesController::class, 'ayudantesPdf']);
        });

        Route::get('/modulos', [ModulosController::class, 'index']);
        Route::get('/modulos/{id}', [ModulosController::class, 'show']);
        Route::get('/horarios', [HorariosController::class, 'index']);
        Route::get('/horarios/{id}', [HorariosController::class, 'show']);
        Route::get('/profesores', [ProfesoresController::class, 'index']);
        Route::get('/profesores/{id}', [ProfesoresController::class, 'show']);
        Route::get('/ayudantes', [AyudantesController::class, 'index']);
        Route::get('/ayudantes/{id}', [AyudantesController::class, 'show']);

        Route::get('/inscripciones/calendario-global', [InscripcionesController::class, 'calendarioGlobal']);
        Route::apiResource('inscripciones', InscripcionesController::class);
        Route::apiResource('asistencias', AsistenciasController::class)->except(['destroy', 'show']);
        Route::apiResource('pagos', PagosController::class);
        Route::get('/pagos/{id}/recibo.pdf', [PagosController::class, 'reciboPdf']);
        Route::get('/alertas', [AlertasController::class, 'index']);
        Route::get('/alertas/{id}', [AlertasController::class, 'show']);
        Route::patch('/alertas/{id}', [AlertasController::class, 'update']);
    });
});
