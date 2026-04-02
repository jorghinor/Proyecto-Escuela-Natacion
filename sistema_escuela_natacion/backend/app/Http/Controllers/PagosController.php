<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PagosController extends Controller
{
    public function index(Request $request)
    {
        $query = Pago::with(['inscripcion.alumno', 'inscripcion.modulo', 'recepcionista']);

        if ($request->filled('alumno_id')) {
            $alumnoId = $request->integer('alumno_id');
            $query->whereHas('inscripcion', fn ($q) => $q->where('alumno_id', $alumnoId));
        }
        if ($request->filled('recepcionista_id')) {
            $query->where('recepcionista_id', $request->integer('recepcionista_id'));
        }
        if ($request->filled('estado_pago')) {
            $query->where('estado_pago', $request->string('estado_pago')->toString());
        }
        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_pago', '>=', $request->date('fecha_desde'));
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_pago', '<=', $request->date('fecha_hasta'));
        }

        return response()->json(
            $this->paginateAndSort(
                $request,
                $query,
                ['id', 'fecha_pago', 'monto_pagado', 'monto_total', 'estado_pago'],
                'fecha_pago',
                'desc'
            )
        );
    }

    public function show(int $id)
    {
        return response()->json(
            Pago::with(['inscripcion.alumno', 'inscripcion.modulo', 'recepcionista'])->findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'inscripcion_id' => ['required', 'integer', 'exists:inscripciones,id'],
            'monto_total' => ['required', 'numeric', 'min:0'],
            'monto_pagado' => ['required', 'numeric', 'min:0'],
            'fecha_pago' => ['nullable', 'date'],
            'metodo_pago' => ['required', 'in:Efectivo,Tarjeta,Transferencia'],
            'estado_pago' => ['required', 'in:Completado,Pendiente,Parcial'],
            'numero_recibo' => ['nullable', 'string', 'max:20', 'unique:pagos,numero_recibo'],
        ]);

        $data['recepcionista_id'] = $request->user()->id;
        $data['fecha_pago'] = $data['fecha_pago'] ?? now();

        if (empty($data['numero_recibo'])) {
            $data['numero_recibo'] = 'REC' . now()->format('ymdHi') . Str::upper(Str::random(4));
        }

        $pago = Pago::create($data);

        return response()->json($pago->load(['inscripcion.alumno', 'inscripcion.modulo', 'recepcionista']), 201);
    }

    public function update(Request $request, int $id)
    {
        $pago = Pago::findOrFail($id);

        $data = $request->validate([
            'inscripcion_id' => ['sometimes', 'required', 'integer', 'exists:inscripciones,id'], // Permitir cambiar inscripción
            'monto_total' => ['nullable', 'numeric', 'min:0'],
            'monto_pagado' => ['nullable', 'numeric', 'min:0'],
            'fecha_pago' => ['nullable', 'date'],
            'metodo_pago' => ['nullable', 'in:Efectivo,Tarjeta,Transferencia'],
            'estado_pago' => ['nullable', 'in:Completado,Pendiente,Parcial'],
            'numero_recibo' => ['nullable', 'string', 'max:20', 'unique:pagos,numero_recibo,' . $pago->id],
        ]);

        $pago->fill($data);
        $pago->save();

        return response()->json($pago->load(['inscripcion.alumno', 'inscripcion.modulo', 'recepcionista']));
    }

    public function destroy(int $id)
    {
        $pago = Pago::findOrFail($id);
        $pago->delete();

        return response()->json(['message' => 'Pago eliminado']);
    }

    public function reciboPdf(int $id)
    {
        $pago = Pago::with(['inscripcion.alumno', 'inscripcion.modulo', 'recepcionista'])->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reportes.recibo', [
            'pago' => $pago,
        ]);

        return $pdf->download('recibo_' . $pago->numero_recibo . '.pdf');
    }
}
