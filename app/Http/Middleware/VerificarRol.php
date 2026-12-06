<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$rolesPermitidos): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (in_array($user->rol, $rolesPermitidos, true)) {
            return $next($request);
        }

        return match ($user->rol) {
            'administrador' => redirect()->route('hadmin'),
            'barbero'       => redirect()->route('hbarbero'),
            'cliente'       => redirect()->route('hclient'),
            default         => abort(403, 'Rol no válido en el sistema.'),
        };
    }
}