<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $subdomain = $this->getSubdomain($request);
        $tenant = null;

        // Prioridad 1: Subdominio (para producción o local con subdominios)
        if ($subdomain) {
            $tenant = Tenant::where('subdomain', $subdomain)->first();
        }

        // Prioridad 2: Usuario Autenticado (para localhost directo)
        if (!$tenant) {
            // Obtenemos el usuario del token sin disparar el scope
            $user = Auth::guard('api')->user();
            if ($user && $user->tenant_id) {
                $tenant = Tenant::find($user->tenant_id);
            }
        }

        if ($tenant) {
            // Vincular la instancia globalmente
            app()->instance('tenant', $tenant);
            config(['app.timezone' => $tenant->timezone ?? config('app.timezone')]);
        }

        return $next($request);
    }

    private function getSubdomain(Request $request): ?string
    {
        $host = $request->getHost();
        $parts = explode('.', $host);

        if (count($parts) >= 2 && $parts[count($parts)-1] === 'localhost' && $parts[0] !== 'localhost') {
            return $parts[0];
        }

        if (count($parts) > 2 && !in_array($parts[0], ['www', 'api'])) {
            return $parts[0];
        }

        return null;
    }
}
