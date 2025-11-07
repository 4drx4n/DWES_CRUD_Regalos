<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HorarioOficina
{
    /**
     * Maneja la petición entrante.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Hora actual (zona horaria Madrid)
        $horaActual = now('Europe/Madrid')->format('H'); // Devuelve 00–23

        // Rango permitido: 15:00 a 20:00 inclusive
        if ($horaActual < 15 || $horaActual > 20) {
            return redirect('/')
                ->with('error', 'Acceso denegado: solo disponible entre las 15:00 y las 20:00.');
        }

        return $next($request);
    }
}