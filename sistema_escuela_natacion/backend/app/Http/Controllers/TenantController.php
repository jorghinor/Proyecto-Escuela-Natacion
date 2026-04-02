<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::paginate(15);
        return response()->json($tenants);
    }

    public function show(Tenant $tenant)
    {
        return response()->json($tenant);
    }

    public function store(Request $request)
    {
        // Validamos tanto los datos de la escuela como los del admin manual
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'required|string|unique:tenants|max:100',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',

            // Datos del Administrador Manual
            'admin_nombres' => 'required|string|max:100',
            'admin_email' => 'required|email|unique:usuarios,email',
            'admin_password' => 'required|string|min:6',
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                // 1. Crear la Escuela
                $tenant = Tenant::create([
                    'name' => $validated['name'],
                    'subdomain' => $validated['subdomain'],
                    'email' => $validated['email'] ?? $validated['admin_email'],
                    'phone' => $validated['phone'],
                    'status' => 'active'
                ]);

                // 2. Crear Roles Únicos para esta escuela
                $roleAdmin = Role::create([
                    'tenant_id' => $tenant->id,
                    'nombre' => 'Administrador (' . $tenant->subdomain . ')',
                    'descripcion' => 'Acceso total a ' . $tenant->name
                ]);

                Role::create([
                    'tenant_id' => $tenant->id,
                    'nombre' => 'Recepcionista (' . $tenant->subdomain . ')',
                    'descripcion' => 'Gestión para ' . $tenant->name
                ]);

                // 3. Crear el Usuario Administrador con los datos MANUALES
                User::create([
                    'tenant_id' => $tenant->id,
                    'rol_id' => $roleAdmin->id,
                    'nombres' => $validated['admin_nombres'],
                    'apellidos' => 'Administrador',
                    'email' => $validated['admin_email'],
                    'password' => Hash::make($validated['admin_password']),
                    'activo' => true
                ]);

                return response()->json($tenant, 201);
            });
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear escuela: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'subdomain' => [
                'sometimes',
                'required',
                'string',
                Rule::unique('tenants')->ignore($tenant->id),
            ],
            'email' => 'sometimes|email',
            'phone' => 'nullable|string|max:20',
        ]);

        $tenant->update($validated);
        return response()->json($tenant);
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();
        return response()->json(['message' => 'Escuela eliminada']);
    }
}
