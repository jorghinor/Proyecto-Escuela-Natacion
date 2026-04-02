<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $query = Auditoria::query();

        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->integer('usuario_id'));
        }
        if ($request->filled('tabla')) {
            $query->where('tabla_afectada', $request->string('tabla')->toString());
        }
        if ($request->filled('desde')) {
            $query->whereDate('fecha_hora', '>=', $request->date('desde'));
        }
        if ($request->filled('hasta')) {
            $query->whereDate('fecha_hora', '<=', $request->date('hasta'));
        }

        return response()->json(
            $this->paginateAndSort($request, $query, ['id', 'usuario_id', 'fecha_hora'], 'fecha_hora', 'desc')
        );
    }

    public function show(int $id)
    {
        return response()->json(Auditoria::findOrFail($id));
    }
}
