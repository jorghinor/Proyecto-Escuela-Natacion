<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Tenant;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Crear un Tenant (Escuela) base usando las columnas reales: subdomain y name
            $tenant = Tenant::updateOrCreate(
                ['subdomain' => 'admin'],
                [
                    'name' => 'Escuela de Natación Central',
                    'email' => 'admin@demo.com',
                    'status' => 'active', // Usamos status según el estándar de tu tabla
                ]
            );

            // 2. Asegurar que el Rol de Administrador existe (ID 1)
            DB::table('roles')->updateOrInsert(
                ['id' => 1],
                ['nombre' => 'Administrador']
            );

            // 3. Crear el Usuario Administrador
            // Usamos withoutGlobalScopes para evitar el error "Target class [tenant] does not exist"
            // ya que en este punto no hay un inquilino activo en la sesión de consola.
            User::withoutEvents(function () use ($tenant) {
                User::withoutGlobalScopes()->updateOrCreate(
                    ['email' => 'admin@demo.com'],
                    [
                        'nombres' => 'Admin',
                        'apellidos' => 'General',
                        'telefono' => '123456789',
                        'password' => Hash::make('admin123'),
                        'rol_id' => 1,
                        'tenant_id' => $tenant->id,
                        'activo' => true,
                    ]
                );
            });
        });

        $this->command->info('Configuración exitosa. Usuario: admin@demo.com | Password: admin123');
    }
}