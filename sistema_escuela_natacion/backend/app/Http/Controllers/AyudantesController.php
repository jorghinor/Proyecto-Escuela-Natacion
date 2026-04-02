<?php

namespace App\Http\Controllers;

use App\Models\Ayudante;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AyudantesController extends Controller
{
    public function index(Request $request)
    {
        $query = Ayudante::query();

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
        return response()->json(Ayudante::findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codigo' => ['nullable', 'string', 'max:20', 'unique:ayudantes,codigo'],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150', 'unique:ayudantes,email'],
            'fecha_ingreso' => ['nullable', 'date'],
            'activo' => ['nullable', 'boolean'],
            'observaciones' => ['nullable', 'string'],
        ]);

        if (empty($data['codigo'])) {
            $data['codigo'] = 'AYU' . now()->format('ymdHi') . Str::upper(Str::random(4));
        }

        $data['activo'] = $data['activo'] ?? true;

        $ayudante = Ayudante::create($data);

        return response()->json($ayudante, 201);
    }

    public function update(Request $request, int $id)
    {
        $ayudante = Ayudante::findOrFail($id);

        $data = $request->validate([
            'codigo' => ['nullable', 'string', 'max:20', 'unique:ayudantes,codigo,' . $ayudante->id],
            'nombres' => ['sometimes', 'required', 'string', 'max:100'],
            'apellidos' => ['sometimes', 'required', 'string', 'max:100'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150', 'unique:ayudantes,email,' . $ayudante->id],
            'fecha_ingreso' => ['nullable', 'date'],
            'activo' => ['nullable', 'boolean'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $ayudante->fill($data);
        $ayudante->save();

        return response()->json($ayudante);
    }

    public function destroy(int $id)
    {
        $ayudante = Ayudante::findOrFail($id);
        $ayudante->delete();

        return response()->json(['message' => 'Ayudante eliminado']);
    }
}
