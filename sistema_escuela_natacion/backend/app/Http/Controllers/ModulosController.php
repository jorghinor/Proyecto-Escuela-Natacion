<?php

namespace App\Http\Controllers;

use App\Models\Modulo;
use Illuminate\Http\Request;

class ModulosController extends Controller
{
    public function index(Request $request)
    {
        $query = Modulo::query();

        if ($request->filled('activo')) {
            $query->where('activo', $request->boolean('activo'));
        }
        if ($request->filled('search')) {
            $term = '%' . $request->string('search')->toString() . '%';
            $query->where('nombre', 'like', $term);
        }

        return response()->json(
            $this->paginateAndSort($request, $query, ['id', 'nombre', 'total_clases', 'precio'], 'id')
        );
    }

    public function show(int $id)
    {
        return response()->json(Modulo::findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'descripcion' => ['nullable', 'string'],
            'total_clases' => ['nullable', 'integer', 'min:1'],
            'clases_por_semana' => ['nullable', 'integer', 'min:1', 'max:7'],
            'semanas' => ['nullable', 'integer', 'min:1'],
            'duracion_minutos' => ['nullable', 'integer', 'min:15'],
            'precio' => ['nullable', 'numeric', 'min:0'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $data['activo'] = $data['activo'] ?? true;

        $modulo = Modulo::create($data);

        return response()->json($modulo, 201);
    }

    public function update(Request $request, int $id)
    {
        $modulo = Modulo::findOrFail($id);

        $data = $request->validate([
            'nombre' => ['sometimes', 'required', 'string', 'max:120'],
            'descripcion' => ['nullable', 'string'],
            'total_clases' => ['nullable', 'integer', 'min:1'],
            'clases_por_semana' => ['nullable', 'integer', 'min:1', 'max:7'],
            'semanas' => ['nullable', 'integer', 'min:1'],
            'duracion_minutos' => ['nullable', 'integer', 'min:15'],
            'precio' => ['nullable', 'numeric', 'min:0'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $modulo->fill($data);
        $modulo->save();

        return response()->json($modulo);
    }

    public function destroy(int $id)
    {
        $modulo = Modulo::findOrFail($id);
        $modulo->delete();

        return response()->json(['message' => 'Modulo eliminado']);
    }
}
