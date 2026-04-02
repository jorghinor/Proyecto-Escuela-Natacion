<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        // Obtenemos el rol saltándonos el Scope Global de Tenant
        // Esto permite cargar el rol aunque se haya creado con un prefijo o en otro contexto
        $role = $user->role()->withoutGlobalScopes()->first();

        if (!$role) {
            return response()->json(['message' => 'No autorizado: Usuario sin rol asignado'], 403);
        }

        $rolNombreUser = $role->nombre;

        // Verificamos si el rol del usuario coincide con alguno de los permitidos.
        // Usamos str_contains para permitir nombres como "Administrador (norte)" o "Recepcionista (sur)"
        $hasPermission = false;
        foreach ($roles as $requiredRole) {
            if (str_contains($rolNombreUser, $requiredRole)) {
                $hasPermission = true;
                break;
            }
        }

        if (!$hasPermission) {
            return response()->json([
                'message' => 'No autorizado: Permisos insuficientes para el rol ' . $rolNombreUser
            ], 403);
        }

        return $next($request);
    }
}
