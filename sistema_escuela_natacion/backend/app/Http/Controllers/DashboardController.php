<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Alerta;
use App\Models\Inscripcion;
use App\Models\Pago;
use App\Models\Horario;
use App\Models\Asistencia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function resumen()
    {
        try {
            $hoy = now()->toDateString();
            $mesActual = now()->format('Y-m');

            // Métricas rápidas
            $ingresosDia = Pago::whereDate('fecha_pago', $hoy)->sum('monto_pagado');
            $ingresosMes = Pago::whereRaw('DATE_FORMAT(fecha_pago, "%Y-%m") = ?', [$mesActual])->sum('monto_pagado');
            $alertasPendientes = Alerta::where('resuelta', false)->count();

            // 1. Ocupación por horario
            $horarios = Horario::where('activo', true)->get();
            $ocupacion = $horarios->map(function($h) {
                $count = Inscripcion::where('horario_id', $h->id)
                    ->where('estado', 'Activo')
                    ->count();

                return [
                    'horario_id' => $h->id,
                    'hora_inicio' => $h->hora_inicio,
                    'dia_semana' => $h->dia_semana,
                    'total_alumnos' => $count,
                    'estado_carga' => $count >= $h->cupo_maximo ? 'Saturado' : ($count >= ($h->cupo_maximo * 0.8) ? 'Alto' : 'Normal')
                ];
            });

            // 2. Ingresos últimos 6 meses
            $ingresosMensuales = Pago::select(
                DB::raw('DATE_FORMAT(fecha_pago, "%Y-%m") as periodo'),
                DB::raw('SUM(monto_pagado) as total')
            )
            ->where('fecha_pago', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('periodo')
            ->orderBy('periodo')
            ->get();

            // 3. Distribución por Niveles
            $alumnosPorNivel = Alumno::select('nivel', DB::raw('count(*) as total'))
                ->where('activo', true)
                ->groupBy('nivel')
                ->get();

            // 4. Rendimiento Recepcionistas
            $rendimientoRecepcionistas = Pago::join('usuarios', 'pagos.recepcionista_id', '=', 'usuarios.id')
                ->select(
                    DB::raw("CONCAT(usuarios.nombres, ' ', usuarios.apellidos) as nombre"),
                    DB::raw('SUM(monto_pagado) as total')
                )
                ->where('fecha_pago', '>=', now()->startOfMonth())
                ->groupBy('usuarios.id', 'usuarios.nombres', 'usuarios.apellidos')
                ->orderByDesc('total')
                ->limit(5)
                ->get();

            // 5. Ocupación por Día de la Semana
            $ocupacionPorDia = Horario::select('dia_semana', DB::raw('count(*) as total'))
                ->where('activo', true)
                ->groupBy('dia_semana')
                ->get();

            // 6. Estado de Inscripciones
            $estadoModulos = Inscripcion::select('estado', DB::raw('count(*) as total'))
                ->groupBy('estado')
                ->get();

            // Tasa de Asistencia (CORREGIDO: Usando el modelo para respetar el TenantScope)
            $registrosAsistencia = Asistencia::where('fecha', '>=', now()->subDays(30))->get();

            $tasaAsistencia = 0;
            if ($registrosAsistencia->count() > 0) {
                $totalAsistio = $registrosAsistencia->where('asistio', true)->count();
                $tasaAsistencia = round(($totalAsistio / $registrosAsistencia->count()) * 100, 1);
            }

            return response()->json([
                'alumnos_total' => Alumno::count(),
                'alumnos_activos' => Alumno::where('activo', true)->count(),
                'inscripciones_activas' => Inscripcion::where('estado', 'Activo')->count(),
                'alertas_pendientes' => $alertasPendientes,
                'ingresos_dia' => (float)$ingresosDia,
                'ingresos_mes' => (float)$ingresosMes,
                'ocupacion_horarios' => $ocupacion,
                'grafica_ingresos' => $ingresosMensuales,
                'grafica_niveles' => $alumnosPorNivel,
                'grafica_recepcion' => $rendimientoRecepcionistas,
                'grafica_dia' => $ocupacionPorDia,
                'grafica_estados' => $estadoModulos,
                'tasa_asistencia' => $tasaAsistencia
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en Dashboard: ' . $e->getMessage());
            return response()->json(['message' => 'Error al cargar el resumen del dashboard'], 500);
        }
    }
}
