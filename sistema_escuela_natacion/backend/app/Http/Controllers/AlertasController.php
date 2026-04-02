<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use Illuminate\Http\Request;

class AlertasController extends Controller
{
    public function index(Request $request)
    {
        $query = Alerta::with(['alumno', 'inscripcion']);

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->string('tipo')->toString());
        }
        if ($request->filled('resuelta')) {
            $query->where('resuelta', $request->boolean('resuelta'));
        }
        if ($request->filled('search')) {
            $term = '%' . $request->string('search')->toString() . '%';
            $query->where(function ($q) use ($term) {
                $q->where('tipo', 'like', $term)
                    ->orWhere('mensaje', 'like', $term);
            });
        }

        return response()->json(
            $this->paginateAndSort(
                $request,
                $query,
                ['id', 'tipo', 'severidad', 'resuelta', 'creado_en'],
                'id'
            )
        );
    }

    public function show(int $id)
    {
        return response()->json(Alerta::with(['alumno', 'inscripcion'])->findOrFail($id));
    }

    public function update(Request $request, int $id)
    {
        $alerta = Alerta::findOrFail($id);

        $data = $request->validate([
            'resuelta' => ['required', 'boolean'],
        ]);

        $alerta->resuelta = $data['resuelta'];
        $alerta->save();

        return response()->json($alerta);
    }
}
