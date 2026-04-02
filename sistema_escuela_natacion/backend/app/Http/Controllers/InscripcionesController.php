<?php

namespace App\Http\Controllers;

use App\Models\CalendarioClase;
use App\Models\Alerta;
use App\Models\Inscripcion;
use App\Models\Modulo;
use App\Models\Horario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InscripcionesController extends Controller
{
    private const MODULO_ALERTA_CLASES_MIN = 3;
    private const MODULO_ALERTA_DIAS_FIN = 7;

    public function index(Request $request)
    {
        $query = Inscripcion::with(['alumno', 'modulo', 'horario', 'profesor', 'recepcionista']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->string('estado')->toString());
        }
        if ($request->filled('alumno_id')) {
            $query->where('alumno_id', $request->integer('alumno_id'));
        }
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_inicio', '>=', $request->date('fecha_inicio'));
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha_fin', '<=', $request->date('fecha_fin'));
        }
        if ($request->filled('search')) {
            $term = '%' . $request->string('search')->toString() . '%';
            $query->where(function ($q) use ($term) {
                $q->whereHas('alumno', function ($sub) use ($term) {
                    $sub->where('nombres', 'like', $term)
                        ->orWhere('apellidos', 'like', $term);
                })->orWhereHas('modulo', function ($sub) use ($term) {
                    $sub->where('nombre', 'like', $term);
                });
            });
        }

        return response()->json(
            $this->paginateAndSort(
                $request,
                $query,
                ['id', 'fecha_inicio', 'fecha_fin', 'estado', 'clases_restantes'],
                'id'
            )
        );
    }

    public function calendarioGlobal(Request $request)
    {
        try {
            // Obtenemos fechas de forma segura
            $desdeStr = $request->input('desde') ?: Carbon::now()->startOfWeek()->toDateString();
            $hastaStr = $request->input('hasta') ?: Carbon::now()->endOfWeek()->toDateString();

            // 1. Obtenemos las inscripciones del tenant actual
            // Esto garantiza que solo busquemos clases de esta escuela
            $inscripcionIds = Inscripcion::pluck('id')->toArray();

            if (empty($inscripcionIds)) {
                return response()->json([]);
            }

            // 2. Buscamos las clases de esas inscripciones
            // Cargamos las relaciones necesarias
            $clases = CalendarioClase::with([
                'inscripcion.alumno',
                'inscripcion.horario',
                'inscripcion.modulo',
                'inscripcion.profesor'
            ])
            ->whereIn('inscripcion_id', $inscripcionIds)
            ->whereBetween('fecha_clase', [$desdeStr, $hastaStr])
            ->get();

            // 3. Ordenamos manualmente para evitar problemas de SQL
            $clasesOrdenadas = $clases->sort(function ($a, $b) {
                // Por fecha
                if ($a->fecha_clase != $b->fecha_clase) {
                    return $a->fecha_clase > $b->fecha_clase ? 1 : -1;
                }
                // Por hora de inicio (si existe la relación)
                $horaA = $a->inscripcion?->horario?->hora_inicio ?? '00:00:00';
                $horaB = $b->inscripcion?->horario?->hora_inicio ?? '00:00:00';
                return strcmp($horaA, $horaB);
            })->values();

            return response()->json($clasesOrdenadas);

        } catch (\Exception $e) {
            Log::error('Error Crítico en Calendario Global: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error al procesar la agenda: ' . $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function show(int $id)
    {
        $inscripcion = Inscripcion::with(['alumno', 'modulo', 'horario', 'profesor', 'recepcionista'])
            ->findOrFail($id);

        return response()->json($inscripcion);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alumno_id' => ['required', 'integer', 'exists:alumnos,id'],
            'modulo_id' => ['required', 'integer', 'exists:modulos,id'],
            'horario_id' => ['required', 'integer', 'exists:horarios,id'],
            'profesor_id' => ['nullable', 'integer', 'exists:profesores,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date'],
            'clases_totales' => ['nullable', 'integer', 'min:1'],
            'estado' => ['nullable', 'in:Activo,Finalizado,Cancelado'],
            'observacion' => ['nullable', 'string'],
        ]);

        try {
            return DB::transaction(function () use ($data, $request) {
                $modulo = Modulo::findOrFail($data['modulo_id']);

                if (empty($data['clases_totales'])) {
                    $data['clases_totales'] = $modulo->total_clases;
                }

                if (empty($data['fecha_fin'])) {
                    $data['fecha_fin'] = Carbon::parse($data['fecha_inicio'])
                        ->addWeeks($modulo->semanas)
                        ->subDay()
                        ->toDateString();
                }

                $data['clases_restantes'] = $data['clases_totales'];
                $data['estado'] = $data['estado'] ?? 'Activo';
                $data['recepcionista_id'] = $request->user()->id;

                $inscripcion = Inscripcion::create($data);

                $this->generarCalendario($inscripcion);
                $this->crearAlertaFinModulo($inscripcion);
                $this->crearAlertaCargaHorario($inscripcion->horario_id);

                return response()->json(
                    $inscripcion->load(['alumno', 'modulo', 'horario', 'profesor', 'recepcionista']),
                    201
                );
            });
        } catch (\Exception $e) {
            Log::error('Error al crear inscripción: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error interno al procesar la inscripción',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, int $id)
    {
        $inscripcion = Inscripcion::findOrFail($id);

        $data = $request->validate([
            'horario_id' => ['sometimes', 'required', 'integer', 'exists:horarios,id'],
            'profesor_id' => ['nullable', 'integer', 'exists:profesores,id'],
            'fecha_inicio' => ['sometimes', 'required', 'date'],
            'fecha_fin' => ['nullable', 'date'],
            'clases_totales' => ['nullable', 'integer', 'min:1'],
            'estado' => ['nullable', 'in:Activo,Finalizado,Cancelado'],
            'observacion' => ['nullable', 'string'],
        ]);

        try {
            return DB::transaction(function () use ($inscripcion, $data) {
                $recalcularCalendario = isset($data['fecha_inicio']) || isset($data['horario_id']) || isset($data['clases_totales']);

                $inscripcion->fill($data);

                if (isset($data['fecha_inicio']) && empty($data['fecha_fin'])) {
                    $modulo = Modulo::findOrFail($inscripcion->modulo_id);
                    $inscripcion->fecha_fin = Carbon::parse($data['fecha_inicio'])
                        ->addWeeks($modulo->semanas)
                        ->subDay()
                        ->toDateString();
                }

                if (array_key_exists('clases_totales', $data)) {
                    $inscripcion->clases_restantes = $data['clases_totales'];
                }

                $inscripcion->save();

                if ($recalcularCalendario) {
                    $this->generarCalendario($inscripcion);
                }

                $this->crearAlertaFinModulo($inscripcion);
                $this->crearAlertaCargaHorario($inscripcion->horario_id);

                return response()->json(
                    $inscripcion->load(['alumno', 'modulo', 'horario', 'profesor', 'recepcionista'])
                );
            });
        } catch (\Exception $e) {
            Log::error('Error al actualizar inscripción: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error interno al actualizar la inscripción',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(int $id)
    {
        $inscripcion = Inscripcion::findOrFail($id);
        $inscripcion->estado = 'Cancelado';
        $inscripcion->clases_restantes = 0;
        $inscripcion->save();

        return response()->json(['message' => 'Inscripcion cancelada']);
    }

    private function generarCalendario(Inscripcion $inscripcion): void
    {
        CalendarioClase::where('inscripcion_id', $inscripcion->id)->delete();

        $horario = Horario::findOrFail($inscripcion->horario_id);

        $diaNombre = strtolower($horario->dia_semana);
        $diaNombre = str_replace(['é', 'á'], ['e', 'a'], $diaNombre);

        $map = [
            'lunes' => Carbon::MONDAY,
            'martes' => Carbon::TUESDAY,
            'miercoles' => Carbon::WEDNESDAY,
            'jueves' => Carbon::THURSDAY,
            'viernes' => Carbon::FRIDAY,
            'sabado' => Carbon::SATURDAY,
            'domingo' => Carbon::SUNDAY,
        ];

        $fechaInicio = Carbon::parse($inscripcion->fecha_inicio);
        $fechaFin = Carbon::parse($inscripcion->fecha_fin);
        $diaSemana = $map[$diaNombre] ?? Carbon::MONDAY;

        $fecha = $fechaInicio->copy();

        while ($fecha->dayOfWeek !== $diaSemana && $fecha->lte($fechaFin)) {
            $fecha->addDay();
        }

        $creadas = 0;
        $limiteSeguridad = 100;

        while ($fecha->lte($fechaFin) && $creadas < $inscripcion->clases_totales && $limiteSeguridad > 0) {
            CalendarioClase::create([
                'inscripcion_id' => $inscripcion->id,
                'fecha_clase' => $fecha->toDateString(),
                'estado' => 'Programada',
            ]);
            $creadas++;
            $fecha->addWeek();
            $limiteSeguridad--;
        }
    }

    private function crearAlertaFinModulo(Inscripcion $inscripcion): void
    {
        if ($inscripcion->estado !== 'Activo') {
            return;
        }

        $motivos = [];
        if ($inscripcion->clases_restantes !== null && $inscripcion->clases_restantes <= self::MODULO_ALERTA_CLASES_MIN) {
            $motivos[] = 'clases restantes (' . $inscripcion->clases_restantes . ')';
        }

        if ($inscripcion->fecha_fin) {
            $hoy = Carbon::today();
            $fechaFin = Carbon::parse($inscripcion->fecha_fin);
            if ($fechaFin->between($hoy, $hoy->copy()->addDays(self::MODULO_ALERTA_DIAS_FIN))) {
                $motivos[] = 'fin de modulo cercano (' . $fechaFin->toDateString() . ')';
            }
        }

        if (empty($motivos)) {
            return;
        }

        $existe = Alerta::where('inscripcion_id', $inscripcion->id)
            ->where('tipo', 'Modulo')
            ->where('resuelta', false)
            ->exists();

        if ($existe) {
            return;
        }

        Alerta::create([
            'tipo' => 'Modulo',
            'severidad' => 'Media',
            'mensaje' => 'Modulo por finalizar: ' . implode(', ', $motivos),
            'alumno_id' => $inscripcion->alumno_id,
            'inscripcion_id' => $inscripcion->id,
            'resuelta' => false,
        ]);
    }

    private function crearAlertaCargaHorario(int $horarioId): void
    {
        $total = Inscripcion::where('horario_id', $horarioId)
            ->where('estado', 'Activo')
            ->count();

        if ($total <= 18) {
            return;
        }

        $estado = $total >= 25 ? 'Saturado' : 'Alto';

        $existe = Alerta::where('tipo', 'CargaHorario')
            ->where('resuelta', false)
            ->where('mensaje', 'like', '%Horario ID ' . $horarioId . '%')
            ->exists();

        if ($existe) {
            return;
        }

        Alerta::create([
            'tipo' => 'CargaHorario',
            'severidad' => $total >= 25 ? 'Alta' : 'Media',
            'mensaje' => 'Horario ID ' . $horarioId . ' con carga ' . $estado . ' (' . $total . ' alumnos)',
            'resuelta' => false,
        ]);
    }
}
