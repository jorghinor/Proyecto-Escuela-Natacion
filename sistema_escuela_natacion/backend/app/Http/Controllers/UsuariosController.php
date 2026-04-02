<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuariosController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('rol_id')) {
            $query->where('rol_id', $request->integer('rol_id'));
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
        $usuario = User::with('role')->findOrFail($id);

        return response()->json($usuario);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:usuarios,email'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
            'rol_id' => ['required', 'integer', 'exists:roles,id'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['activo'] = $data['activo'] ?? true;

        $usuario = User::create($data);

        return response()->json($usuario->load('role'), 201);
    }

    public function update(Request $request, int $id)
    {
        $usuario = User::findOrFail($id);

        $data = $request->validate([
            'nombres' => ['sometimes', 'required', 'string', 'max:100'],
            'apellidos' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => ['sometimes', 'required', 'email', 'max:255', 'unique:usuarios,email,' . $usuario->id],
            'telefono' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
            'rol_id' => ['sometimes', 'required', 'integer', 'exists:roles,id'],
            'activo' => ['nullable', 'boolean'],
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $usuario->fill($data);
        $usuario->save();

        return response()->json($usuario->load('role'));
    }

    public function destroy(Request $request, int $id)
    {
        $usuario = User::findOrFail($id);

        if ($request->user()->id === $usuario->id) {
            return response()->json(['message' => 'No puede eliminar su propio usuario'], 422);
        }

        $usuario->delete();

        return response()->json(['message' => 'Usuario eliminado']);
    }
}
