<?php

namespace App\Http\Middleware;

use App\Models\Auditoria;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $response;
        }

        if (!$request->user()) {
            return $response;
        }

        $path = trim($request->path(), '/');
        $segments = $path === '' ? [] : explode('/', $path);

        $segment = $segments[0] ?? null;
        if ($segment === 'api') {
            $segment = $segments[1] ?? null;
        }

        if ($segment === 'auth') {
            return $response;
        }

        $registroId = $request->route('id');

        Auditoria::create([
            'usuario_id' => $request->user()->id,
            'accion' => $request->method() . ' ' . $request->path(),
            'tabla_afectada' => $segment,
            'registro_id' => is_numeric($registroId) ? (int) $registroId : null,
            'ip_address' => $request->ip(),
        ]);

        return $response;
    }
}
