<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use Illuminate\Http\Request;

class HorariosController extends Controller
{
    public function index(Request $request)
    {
        $query = Horario::query();

        if ($request->filled('dia_semana')) {
            $query->where('dia_semana', $request->string('dia_semana')->toString());
        }
        if ($request->filled('hora_inicio')) {
            $query->where('hora_inicio', 'like', '%' . $request->string('hora_inicio')->toString() . '%');
        }
        if ($request->filled('hora_fin')) {
            $query->where('hora_fin', 'like', '%' . $request->string('hora_fin')->toString() . '%');
        }
        if ($request->filled('search')) {
            $term = '%' . $request->string('search')->toString() . '%';
            $query->where(function ($q) use ($term) {
                $q->where('dia_semana', 'like', $term)
                    ->orWhere('hora_inicio', 'like', $term)
                    ->orWhere('hora_fin', 'like', $term);
            });
        }
        if ($request->filled('activo')) {
            $query->where('activo', $request->boolean('activo'));
        }

        return response()->json(
            $this->paginateAndSort($request, $query, ['id', 'dia_semana', 'hora_inicio', 'hora_fin', 'cupo_maximo'], 'id')
        );
    }

    public function show(int $id)
    {
        return response()->json(Horario::findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'dia_semana' => ['required', 'in:Lunes,Martes,Miercoles,Jueves,Viernes,Sabado,Domingo'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i'],
            'cupo_maximo' => ['nullable', 'integer', 'min:1'],
            'activo' => ['nullable', 'boolean'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $this->validarRangoHorario($data['hora_inicio'], $data['hora_fin']);

        $data['activo'] = $data['activo'] ?? true;

        $horario = Horario::create($data);

        return response()->json($horario, 201);
    }

    public function update(Request $request, int $id)
    {
        $horario = Horario::findOrFail($id);

        $data = $request->validate([
            'dia_semana' => ['sometimes', 'required', 'in:Lunes,Martes,Miercoles,Jueves,Viernes,Sabado,Domingo'],
            'hora_inicio' => ['sometimes', 'required', 'date_format:H:i'],
            'hora_fin' => ['sometimes', 'required', 'date_format:H:i'],
            'cupo_maximo' => ['nullable', 'integer', 'min:1'],
            'activo' => ['nullable', 'boolean'],
            'observaciones' => ['nullable', 'string'],
        ]);

        if (isset($data['hora_inicio']) || isset($data['hora_fin'])) {
            $inicio = $data['hora_inicio'] ?? $horario->hora_inicio;
            $fin = $data['hora_fin'] ?? $horario->hora_fin;
            $this->validarRangoHorario($inicio, $fin);
        }

        $horario->fill($data);
        $horario->save();

        return response()->json($horario);
    }

    public function destroy(int $id)
    {
        $horario = Horario::findOrFail($id);
        $horario->delete();

        return response()->json(['message' => 'Horario eliminado']);
    }

    private function validarRangoHorario(string $inicio, string $fin): void
    {
        $inicioMin = $this->toMinutes($inicio);
        $finMin = $this->toMinutes($fin);
        $min = $this->toMinutes('06:00');
        $max = $this->toMinutes('22:00');

        if ($inicioMin < $min || $finMin > $max || $inicioMin >= $finMin) {
            abort(422, 'Horario fuera del rango permitido (06:00 a 22:00).');
        }
    }

    private function toMinutes(string $time): int
    {
        [$h, $m] = explode(':', $time);
        return ((int) $h) * 60 + (int) $m;
    }
}
