<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        
        // Obtener o crear el tenant demo
        $tenant = DB::table('tenants')->first();
        
        if (!$tenant) {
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
        } else {
            $tenantId = $tenant->id;
        }

        DB::table('roles')->insert([
            [
                'tenant_id' => $tenantId,
                'nombre' => 'Administrador',
                'descripcion' => 'Acceso completo al sistema',
                'creado_en' => $now,
                'actualizado_en' => $now,
            ],
            [
                'tenant_id' => $tenantId,
                'nombre' => 'Recepcionista',
                'descripcion' => 'Gestion de inscripciones, asistencia y pagos',
                'creado_en' => $now,
                'actualizado_en' => $now,
            ],
        ]);
    }
}
