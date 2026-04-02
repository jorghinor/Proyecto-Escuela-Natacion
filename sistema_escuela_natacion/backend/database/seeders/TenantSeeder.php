<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        
        // Crear tenant demo
        $tenantId = DB::table('tenants')->insertGetId([
            'name' => 'Escuela de Natación Demo',
            'subdomain' => 'demo',
            'email' => 'demo@escuelanatacion.com',
            'phone' => '+52 55 1234 5678',
            'address' => 'Av. Principal #123',
            'city' => 'Ciudad de México',
            'country' => 'MX',
            'timezone' => 'America/Mexico_City',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Crear roles del tenant
        $adminRoleId = DB::table('roles')->insertGetId([
            'tenant_id' => $tenantId,
            'nombre' => 'Administrador',
            'descripcion' => 'Acceso completo al sistema',
            'creado_en' => $now,
            'actualizado_en' => $now,
        ]);

        DB::table('roles')->insert([
            [
                'tenant_id' => $tenantId,
                'nombre' => 'Recepcionista',
                'descripcion' => 'Gestion de inscripciones, asistencia y pagos',
                'creado_en' => $now,
                'actualizado_en' => $now,
            ],
        ]);

        // Crear usuario admin
        DB::table('usuarios')->insert([
            'tenant_id' => $tenantId,
            'nombres' => 'Administrador',
            'apellidos' => 'Demo',
            'email' => 'admin@demo.com',
            'password' => Hash::make('admin123'),
            'rol_id' => $adminRoleId,
            'activo' => true,
            'creado_en' => $now,
            'actualizado_en' => $now,
        ]);
    }
}
