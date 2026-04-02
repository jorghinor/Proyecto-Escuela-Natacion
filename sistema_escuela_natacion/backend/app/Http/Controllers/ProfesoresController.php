<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfesoresController extends Controller
{
    public function index(Request $request)
    {
        $query = Profesor::query();

        if ($request->filled('activo')) {
            $query->where('activo', $request->boolean('activo'));
        }
        if ($request->filled('search')) {
            $term = '%' . $request->string('search')->toString() . '%';
            $query->where(function ($q) use ($term) {
                $q->where('nombres', 'like', $term)
                    ->orWhere('apellidos', 'like', $term)
                    ->orWhere('email', 'like', $term);
            });
        }

        return response()->json(
            $this->paginateAndSort($request, $query, ['id', 'nombres', 'apellidos', 'email'], 'id')
        );
    }

    public function show(int $id)
    {
        return response()->json(Profesor::findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codigo' => ['nullable', 'string', 'max:20', 'unique:profesores,codigo'],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150', 'unique:profesores,email'],
            'especialidad' => ['nullable', 'string', 'max:120'],
            'fecha_ingreso' => ['nullable', 'date'],
            'activo' => ['nullable', 'boolean'],
            'observaciones' => ['nullable', 'string'],
        ]);

        if (empty($data['codigo'])) {
            $data['codigo'] = 'PRO' . now()->format('ymdHi') . Str::upper(Str::random(4));
        }

        $data['activo'] = $data['activo'] ?? true;

        $profesor = Profesor::create($data);

        return response()->json($profesor, 201);
    }

    public function update(Request $request, int $id)
    {
        $profesor = Profesor::findOrFail($id);

        $data = $request->validate([
            'codigo' => ['nullable', 'string', 'max:20', 'unique:profesores,codigo,' . $profesor->id],
            'nombres' => ['sometimes', 'required', 'string', 'max:100'],
            'apellidos' => ['sometimes', 'required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150', 'unique:profesores,email,' . $profesor->id],
            'especialidad' => ['nullable', 'string', 'max:120'],
            'fecha_ingreso' => ['nullable', 'date'],
            'activo' => ['nullable', 'boolean'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $profesor->fill($data);
        $profesor->save();

        return response()->json($profesor);
    }

    public function destroy(int $id)
    {
        $profesor = Profesor::findOrFail($id);
        $profesor->delete();

        return response()->json(['message' => 'Profesor eliminado']);
    }
}
