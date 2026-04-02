<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AlumnosController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $this->paginateAndSort(
                $request,
                Alumno::query()
                    ->when($request->filled('activo'), fn ($q) => $q->where('activo', $request->boolean('activo')))
                    ->when($request->filled('search'), function ($q) use ($request) {
                        $term = '%' . $request->string('search')->toString() . '%';
                        $q->where(function ($sub) use ($term) {
                            $sub->where('nombres', 'like', $term)
                                ->orWhere('apellidos', 'like', $term)
                                ->orWhere('documento_identidad', 'like', $term)
                                ->orWhere('email', 'like', $term);
                        });
                    }),
                ['id', 'nombres', 'apellidos', 'documento_identidad', 'email'],
                'id'
            )
        );
    }

    public function show(int $id)
    {
        $alumno = Alumno::findOrFail($id);

        return response()->json($alumno);
    }

    public function detalle(int $id)
    {
        $alumno = Alumno::with([
            'inscripciones.modulo',
            'inscripciones.horario',
            'inscripciones.profesor',
            'inscripciones.pagos.recepcionista',
            'inscripciones.asistencias',
            'inscripciones.calendario',
        ])->findOrFail($id);

        $inscripciones = $alumno->inscripciones ?? collect();
        $pagos = $inscripciones->flatMap->pagos->values();
        $asistencias = $inscripciones->flatMap->asistencias->values();
        $calendario = $this->buildCalendario($inscripciones, $asistencias);
        $resumenSemanal = $this->buildResumenSemanal($calendario);

        $asistenciasTotal = $asistencias->count();
        $asistenciasOk = $asistencias->where('asistio', true)->count();
        $faltas = $asistencias->where('asistio', false)->count();

        return response()->json([
            'alumno' => $alumno,
            'inscripciones' => $inscripciones,
            'pagos' => $pagos,
            'asistencias' => $asistencias,
            'calendario' => $calendario,
            'resumen_semanal' => $resumenSemanal,
            'pagos_total' => $pagos->sum('monto_pagado'),
            'asistencias_total' => $asistenciasTotal,
            'asistencias_ok' => $asistenciasOk,
            'faltas' => $faltas,
        ]);
    }

    public function resumenSemanalPdf(int $id)
    {
        $alumno = Alumno::with(['inscripciones.asistencias', 'inscripciones.calendario'])->findOrFail($id);
        $inscripciones = $alumno->inscripciones ?? collect();
        $asistencias = $inscripciones->flatMap->asistencias->values();
        $calendario = $this->buildCalendario($inscripciones, $asistencias);
        $resumen = $this->buildResumenSemanal($calendario);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reportes.resumen_semanal', [
            'titulo' => 'Resumen semanal de asistencia',
            'alumno' => $alumno,
            'rows' => $resumen,
        ]);

        return $pdf->download('resumen_semanal_alumno_' . $alumno->id . '.pdf');
    }

    public function resumenSemanalExcel(int $id)
    {
        $alumno = Alumno::with(['inscripciones.asistencias', 'inscripciones.calendario'])->findOrFail($id);
        $inscripciones = $alumno->inscripciones ?? collect();
        $asistencias = $inscripciones->flatMap->asistencias->values();
        $calendario = $this->buildCalendario($inscripciones, $asistencias);
        $resumen = $this->buildResumenSemanal($calendario);

        $headings = ['Semana (Lunes)', 'Programadas', 'Dictadas', 'Canceladas', 'Asistio', 'Falto'];
        $rows = collect($resumen)->map(fn ($row) => [
            $row['semana'],
            $row['programadas'],
            $row['dictadas'],
            $row['canceladas'],
            $row['asistio'],
            $row['falto'],
        ])->all();

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ReporteArrayExport($rows, $headings),
            'resumen_semanal_alumno_' . $alumno->id . '.xlsx'
        );
    }

    private function buildCalendario($inscripciones, $asistencias)
    {
        $asistenciasMap = $asistencias->keyBy(function ($item) {
            return $item->inscripcion_id . '|' . $item->fecha->toDateString();
        });

        return $inscripciones->flatMap->calendario
            ->sortBy('fecha_clase')
            ->values()
            ->map(function ($item) use ($asistenciasMap) {
                $key = $item->inscripcion_id . '|' . $item->fecha_clase->toDateString();
                $asistencia = $asistenciasMap->get($key);

                return [
                    'id' => $item->id,
                    'inscripcion_id' => $item->inscripcion_id,
                    'fecha_clase' => $item->fecha_clase->toDateString(),
                    'estado' => $item->estado,
                    'asistencia_id' => $asistencia?->id,
                    'asistio' => $asistencia?->asistio,
                    'observacion' => $asistencia?->observacion,
                ];
            });
    }

    private function buildResumenSemanal($calendario)
    {
        $resumen = [];
        foreach ($calendario as $item) {
            $fecha = \Carbon\Carbon::parse($item['fecha_clase'])->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString();
            if (!isset($resumen[$fecha])) {
                $resumen[$fecha] = [
                    'semana' => $fecha,
                    'programadas' => 0,
                    'dictadas' => 0,
                    'canceladas' => 0,
                    'asistio' => 0,
                    'falto' => 0,
                ];
            }
            $resumen[$fecha]['programadas'] += 1;
            if ($item['estado'] === 'Dictada') {
                $resumen[$fecha]['dictadas'] += 1;
            }
            if ($item['estado'] === 'Cancelada') {
                $resumen[$fecha]['canceladas'] += 1;
            }
            if ($item['asistio'] === true) {
                $resumen[$fecha]['asistio'] += 1;
            }
            if ($item['asistio'] === false) {
                $resumen[$fecha]['falto'] += 1;
            }
        }

        ksort($resumen);

        return array_values($resumen);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codigo' => ['nullable', 'string', 'max:20', 'unique:alumnos,codigo'],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'documento_identidad' => ['nullable', 'string', 'max:30'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'edad' => ['nullable', 'integer', 'min:0', 'max:120'],
            'sexo' => ['nullable', 'in:Masculino,Femenino,Otro'],
            'nivel' => ['nullable', 'in:Inicial,Intermedio,Avanzado'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'nombre_padre' => ['nullable', 'string', 'max:150'],
            'telefono_padre' => ['nullable', 'string', 'max:30'],
            'email_padre' => ['nullable', 'email', 'max:150'],
            'observaciones' => ['nullable', 'string'],
            'activo' => ['nullable', 'boolean'],
        ]);

        if (empty($data['codigo'])) {
            $data['codigo'] = 'ALU' . now()->format('ymdHi') . Str::upper(Str::random(4));
        }

        $data['activo'] = $data['activo'] ?? true;

        $alumno = Alumno::create($data);

        return response()->json($alumno, 201);
    }

    public function update(Request $request, int $id)
    {
        $alumno = Alumno::findOrFail($id);

        $data = $request->validate([
            'codigo' => ['nullable', 'string', 'max:20', 'unique:alumnos,codigo,' . $alumno->id],
            'nombres' => ['sometimes', 'required', 'string', 'max:100'],
            'apellidos' => ['sometimes', 'required', 'string', 'max:100'],
            'documento_identidad' => ['nullable', 'string', 'max:30'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'edad' => ['nullable', 'integer', 'min:0', 'max:120'],
            'sexo' => ['nullable', 'in:Masculino,Femenino,Otro'],
            'nivel' => ['nullable', 'in:Inicial,Intermedio,Avanzado'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'nombre_padre' => ['nullable', 'string', 'max:150'],
            'telefono_padre' => ['nullable', 'string', 'max:30'],
            'email_padre' => ['nullable', 'email', 'max:150'],
            'observaciones' => ['nullable', 'string'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $alumno->fill($data);
        $alumno->save();

        return response()->json($alumno);
    }

    public function destroy(int $id)
    {
        $alumno = Alumno::findOrFail($id);
        $alumno->delete();

        return response()->json(['message' => 'Alumno eliminado']);
    }
}
