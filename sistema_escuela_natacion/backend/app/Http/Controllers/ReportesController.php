<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Pago;
use App\Models\Alumno;
use App\Models\Profesor;
use App\Models\Ayudante;
use App\Models\Inscripcion;
use App\Models\Horario;
use App\Exports\ReporteArrayExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportesController extends Controller
{
    public function ingresos(Request $request)
    {
        return response()->json($this->ingresosData($request));
    }

    public function alumnosExcel()
    {
        $alumnos = Alumno::all();
        $headings = ['ID', 'Código', 'Nombres', 'Apellidos', 'Documento', 'Nivel', 'Teléfono', 'Email', 'Estado'];
        $rows = $alumnos->map(fn ($a) => [
            $a->id,
            $a->codigo,
            $a->nombres,
            $a->apellidos,
            $a->documento_identidad,
            $a->nivel,
            $a->telefono,
            $a->email,
            $a->activo ? 'Activo' : 'Inactivo'
        ])->all();

        return Excel::download(new ReporteArrayExport($rows, $headings), 'listado_alumnos.xlsx');
    }

    public function alumnosPdf()
    {
        $alumnos = Alumno::all();
        $headings = ['ID', 'Nombres', 'Apellidos', 'Documento', 'Nivel', 'Teléfono'];
        $rows = $alumnos->map(fn ($a) => [
            $a->id,
            $a->nombres,
            $a->apellidos,
            $a->documento_identidad,
            $a->nivel,
            $a->telefono
        ])->all();

        $pdf = Pdf::loadView('reportes.tabla', [
            'titulo' => 'Listado General de Alumnos',
            'headings' => $headings,
            'rows' => $rows,
        ]);

        return $pdf->download('listado_alumnos.pdf');
    }

    public function profesoresExcel()
    {
        $profesores = Profesor::all();
        $headings = ['ID', 'Código', 'Nombres', 'Apellidos', 'Especialidad', 'Teléfono', 'Email', 'Estado'];
        $rows = $profesores->map(fn ($p) => [
            $p->id,
            $p->codigo,
            $p->nombres,
            $p->apellidos,
            $p->especialidad,
            $p->telefono,
            $p->email,
            $p->activo ? 'Activo' : 'Inactivo'
        ])->all();

        return Excel::download(new ReporteArrayExport($rows, $headings), 'listado_profesores.xlsx');
    }

    public function profesoresPdf()
    {
        $profesores = Profesor::all();
        $headings = ['ID', 'Nombres', 'Apellidos', 'Especialidad', 'Teléfono', 'Email'];
        $rows = $profesores->map(fn ($p) => [
            $p->id,
            $p->nombres,
            $p->apellidos,
            $p->especialidad,
            $p->telefono,
            $p->email
        ])->all();

        $pdf = Pdf::loadView('reportes.tabla', [
            'titulo' => 'Listado General de Profesores',
            'headings' => $headings,
            'rows' => $rows,
        ]);

        return $pdf->download('listado_profesores.pdf');
    }

    public function ayudantesExcel()
    {
        $ayudantes = Ayudante::all();
        $headings = ['ID', 'Código', 'Nombres', 'Apellidos', 'Teléfono', 'Email', 'Estado'];
        $rows = $ayudantes->map(fn ($a) => [
            $a->id,
            $a->codigo,
            $a->nombres,
            $a->apellidos,
            $a->telefono,
            $a->email,
            $a->activo ? 'Activo' : 'Inactivo'
        ])->all();

        return Excel::download(new ReporteArrayExport($rows, $headings), 'listado_ayudantes.xlsx');
    }

    public function ayudantesPdf()
    {
        $ayudantes = Ayudante::all();
        $headings = ['ID', 'Nombres', 'Apellidos', 'Teléfono', 'Email'];
        $rows = $ayudantes->map(fn ($a) => [
            $a->id,
            $a->nombres,
            $a->apellidos,
            $a->telefono,
            $a->email
        ])->all();

        $pdf = Pdf::loadView('reportes.tabla', [
            'titulo' => 'Listado General de Ayudantes',
            'headings' => $headings,
            'rows' => $rows,
        ]);

        return $pdf->download('listado_ayudantes.pdf');
    }

    public function asistenciaPorAlumno(Request $request)
    {
        $alumnoId = $request->integer('alumno_id');
        if (!$alumnoId) {
             return response()->json(['message' => 'ID de alumno no proporcionado'], 422);
        }

        $alumno = Alumno::findOrFail($alumnoId);

        $asistidas = Asistencia::whereHas('inscripcion', function ($q) use ($alumnoId) {
            $q->where('alumno_id', $alumnoId);
        })->where('asistio', true)->count();

        $faltas = Asistencia::whereHas('inscripcion', function ($q) use ($alumnoId) {
            $q->where('alumno_id', $alumnoId);
        })->where('asistio', false)->count();

        return response()->json([
            'alumno_id' => $alumnoId,
            'alumno_nombre' => $alumno->nombres . ' ' . $alumno->apellidos,
            'asistidas' => $asistidas,
            'faltas' => $faltas,
        ]);
    }

    public function ocupacionHorarios()
    {
        return response()->json($this->ocupacionData());
    }

    public function modulosActivosTerminados()
    {
        return response()->json($this->modulosData());
    }

    public function rendimientoRecepcionista()
    {
        return response()->json($this->rendimientoData());
    }

    public function ingresosExcel(Request $request)
    {
        $data = $this->ingresosData($request);
        [$headings, $rows] = $this->mapIngresos($data);

        return Excel::download(new ReporteArrayExport($rows, $headings), 'ingresos.xlsx');
    }

    public function ingresosPdf(Request $request)
    {
        $data = $this->ingresosData($request);
        [$headings, $rows] = $this->mapIngresos($data);

        $pdf = Pdf::loadView('reportes.tabla', [
            'titulo' => 'Reporte de Ingresos',
            'headings' => $headings,
            'rows' => $rows,
        ]);

        return $pdf->download('ingresos.pdf');
    }

    public function asistenciaExcel(Request $request)
    {
        $map = $this->mapAsistencia($request);
        if ($map instanceof \Illuminate\Http\JsonResponse) return $map;

        [$headings, $rows] = $map;
        return Excel::download(new ReporteArrayExport($rows, $headings), 'asistencia_alumno.xlsx');
    }

    public function asistenciaPdf(Request $request)
    {
        $map = $this->mapAsistencia($request);
        if ($map instanceof \Illuminate\Http\JsonResponse) return $map;

        [$headings, $rows] = $map;
        $pdf = Pdf::loadView('reportes.tabla', [
            'titulo' => 'Reporte de Asistencia por Alumno',
            'headings' => $headings,
            'rows' => $rows,
        ]);

        return $pdf->download('asistencia_alumno.pdf');
    }

    public function ocupacionExcel()
    {
        $data = $this->ocupacionData();
        $headings = ['ID Horario', 'Hora Inicio', 'Dia Semana', 'Total Alumnos', 'Estado Carga'];
        $rows = $data->map(fn ($row) => [
            $row['horario_id'],
            $row['hora_inicio'],
            $row['dia_semana'],
            $row['total_alumnos'],
            $row['estado_carga'],
        ])->all();

        return Excel::download(new ReporteArrayExport($rows, $headings), 'ocupacion_horarios.xlsx');
    }

    public function ocupacionPdf()
    {
        $data = $this->ocupacionData();
        $headings = ['ID Horario', 'Hora Inicio', 'Dia Semana', 'Total Alumnos', 'Estado Carga'];
        $rows = $data->map(fn ($row) => [
            $row['horario_id'],
            $row['hora_inicio'],
            $row['dia_semana'],
            $row['total_alumnos'],
            $row['estado_carga'],
        ])->all();

        $pdf = Pdf::loadView('reportes.tabla', [
            'titulo' => 'Ocupacion por Horario',
            'headings' => $headings,
            'rows' => $rows,
        ]);

        return $pdf->download('ocupacion_horarios.pdf');
    }

    public function modulosExcel()
    {
        $data = $this->modulosData();
        $headings = ['Estado Modulo', 'Cantidad Total'];
        $rows = $data->map(fn ($row) => [
            $row->estado,
            $row->total,
        ])->all();

        return Excel::download(new ReporteArrayExport($rows, $headings), 'modulos.xlsx');
    }

    public function modulosPdf()
    {
        $data = $this->modulosData();
        $headings = ['Estado Modulo', 'Cantidad Total'];
        $rows = $data->map(fn ($row) => [
            $row->estado,
            $row->total,
        ])->all();

        $pdf = Pdf::loadView('reportes.tabla', [
            'titulo' => 'Modulos Activos / Terminados',
            'headings' => $headings,
            'rows' => $rows,
        ]);

        return $pdf->download('modulos.pdf');
    }

    public function rendimientoExcel()
    {
        $data = $this->rendimientoData();
        $headings = ['Recepcionista', 'Total Pagos Realizados', 'Total Ingresos Generados'];
        $rows = $data->map(fn ($row) => [
            $row->recepcionista,
            $row->total_pagos,
            $row->total_ingresos,
        ])->all();

        return Excel::download(new ReporteArrayExport($rows, $headings), 'rendimiento_recepcionista.xlsx');
    }

    public function rendimientoPdf()
    {
        $data = $this->rendimientoData();
        $headings = ['Recepcionista', 'Total Pagos Realizados', 'Total Ingresos Generados'];
        $rows = $data->map(fn ($row) => [
            $row->recepcionista,
            $row->total_pagos,
            $row->total_ingresos,
        ])->all();

        $pdf = Pdf::loadView('reportes.tabla', [
            'titulo' => 'Rendimiento por Recepcionista',
            'headings' => $headings,
            'rows' => $rows,
        ]);

        return $pdf->download('rendimiento_recepcionista.pdf');
    }

    private function ingresosData(Request $request)
    {
        $periodo = $request->string('periodo', 'diario')->toString();
        $from = $request->date('desde');
        $to = $request->date('hasta');
        $recepcionistaId = $request->input('recepcionista_id');

        $query = Pago::query();

        if ($from) {
            $query->whereDate('fecha_pago', '>=', $from);
        }
        if ($to) {
            $query->whereDate('fecha_pago', '<=', $to);
        }
        if ($recepcionistaId) {
            $query->where('recepcionista_id', $recepcionistaId);
        }

        $select = match ($periodo) {
            'semanal' => 'YEARWEEK(fecha_pago, 1) as periodo',
            'mensual' => 'DATE_FORMAT(fecha_pago, "%Y-%m") as periodo',
            default => 'DATE(fecha_pago) as periodo',
        };

        return $query
            ->selectRaw($select . ', SUM(monto_pagado) as total')
            ->groupBy('periodo')
            ->orderBy('periodo')
            ->get();
    }

    private function ocupacionData()
    {
        // Reemplazamos la consulta a la vista SQL por lógica Eloquent
        // para garantizar que se aplique el TenantScope de forma automática.
        $horarios = Horario::where('activo', true)->get();

        return $horarios->map(function ($h) {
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
    }

    private function modulosData()
    {
        return Inscripcion::select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->get();
    }

    private function rendimientoData()
    {
        return Pago::join('usuarios', 'pagos.recepcionista_id', '=', 'usuarios.id')
            ->select(
                DB::raw("CONCAT(usuarios.nombres, ' ', usuarios.apellidos) as recepcionista"),
                DB::raw('COUNT(pagos.id) as total_pagos'),
                DB::raw('SUM(pagos.monto_pagado) as total_ingresos')
            )
            ->groupBy('usuarios.id', 'usuarios.nombres', 'usuarios.apellidos')
            ->orderByDesc('total_ingresos')
            ->get();
    }

    private function mapIngresos($data): array
    {
        $headings = ['Periodo / Fecha', 'Total Recaudado'];
        $rows = $data->map(fn ($row) => [
            $row->periodo,
            $row->total,
        ])->all();

        return [$headings, $rows];
    }

    private function mapAsistencia(Request $request)
    {
        $alumnoId = $request->integer('alumno_id');
        if (!$alumnoId) {
            return response()->json(['message' => 'ID de alumno inválido'], 422);
        }

        $alumno = Alumno::find($alumnoId);
        if (!$alumno) {
             return response()->json(['message' => 'Alumno no encontrado en esta escuela'], 404);
        }

        $asistidas = Asistencia::whereHas('inscripcion', function ($q) use ($alumnoId) {
            $q->where('alumno_id', $alumnoId);
        })->where('asistio', true)->count();

        $faltas = Asistencia::whereHas('inscripcion', function ($q) use ($alumnoId) {
            $q->where('alumno_id', $alumnoId);
        })->where('asistio', false)->count();

        $headings = ['ID Alumno', 'Nombre Completo', 'Clases Asistidas', 'Faltas Acumuladas'];
        $rows = [[
            $alumnoId,
            $alumno->nombres . ' ' . $alumno->apellidos,
            $asistidas,
            $faltas,
        ]];

        return [$headings, $rows];
    }
}
