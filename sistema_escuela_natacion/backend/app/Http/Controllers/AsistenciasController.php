<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use App\Models\Asistencia;
use App\Models\Inscripcion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsistenciasController extends Controller
{
    private const FALTAS_ALERTA_MIN = 3;
    private const MODULO_ALERTA_CLASES_MIN = 3;
    private const MODULO_ALERTA_DIAS_FIN = 7;

    public function index(Request $request)
    {
        $query = Asistencia::with(['inscripcion.alumno', 'inscripcion.modulo']);

        if ($request->filled('inscripcion_id')) {
            $query->where('inscripcion_id', $request->integer('inscripcion_id'));
        }

        // Si hay fecha, filtramos por ella. Si no, devolvemos los más recientes.
        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->date('fecha'));
        }

        // Aumentamos el límite por defecto para que siempre se vea algo
        return response()->json(
            $this->paginateAndSort($request, $query, ['id', 'fecha', 'inscripcion_id'], 'fecha', 'desc', 50)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'inscripcion_id' => ['required', 'integer', 'exists:inscripciones,id'],
            'fecha' => ['required', 'date'],
            'asistio' => ['required', 'boolean'],
            'observacion' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($data) {
            $asistencia = Asistencia::create($data);

            if (!$asistencia->asistio) {
                $this->crearAlertaFaltas($asistencia->inscripcion_id);
            }
            $this->crearAlertaFinModulo($asistencia->inscripcion_id);

            return response()->json($asistencia->load(['inscripcion.alumno', 'inscripcion.modulo']), 201);
        });
    }

    public function update(Request $request, int $id)
    {
        $asistencia = Asistencia::findOrFail($id);

        $data = $request->validate([
            'asistio' => ['nullable', 'boolean'],
            'observacion' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($asistencia, $data) {
            $original = $asistencia->asistio;
            $asistencia->fill($data);
            $asistencia->save();

            if ($original === false && $asistencia->asistio === true) {
                Inscripcion::where('id', $asistencia->inscripcion_id)
                    ->where('clases_restantes', '>', 0)
                    ->decrement('clases_restantes');
            }

            if ($original === true && $asistencia->asistio === false) {
                Inscripcion::where('id', $asistencia->inscripcion_id)
                    ->increment('clases_restantes');
            }

            if ($asistencia->asistio === false) {
                $this->crearAlertaFaltas($asistencia->inscripcion_id);
            }
            $this->crearAlertaFinModulo($asistencia->inscripcion_id);

            return response()->json($asistencia->load(['inscripcion.alumno', 'inscripcion.modulo']));
        });
    }

    private function crearAlertaFaltas(int $inscripcionId): void
    {
        $faltas = Asistencia::where('inscripcion_id', $inscripcionId)
            ->where('asistio', false)
            ->count();

        if ($faltas < self::FALTAS_ALERTA_MIN) {
            return;
        }

        $existe = Alerta::where('inscripcion_id', $inscripcionId)
            ->where('tipo', 'Faltas')
            ->where('resuelta', false)
            ->exists();

        if ($existe) {
            return;
        }

        $inscripcion = Inscripcion::find($inscripcionId);

        Alerta::create([
            'tipo' => 'Faltas',
            'severidad' => 'Media',
            'mensaje' => 'Alumno con faltas acumuladas (' . $faltas . ')',
            'alumno_id' => $inscripcion?->alumno_id,
            'inscripcion_id' => $inscripcionId,
            'resuelta' => false,
        ]);
    }

    private function crearAlertaFinModulo(int $inscripcionId): void
    {
        $inscripcion = Inscripcion::find($inscripcionId);
        if (!$inscripcion || $inscripcion->estado !== 'Activo') {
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

        $existe = Alerta::where('inscripcion_id', $inscripcionId)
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
            'inscripcion_id' => $inscripcionId,
            'resuelta' => false,
        ]);
    }
}
