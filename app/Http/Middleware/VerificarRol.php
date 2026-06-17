<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        $user = $request->user();

        // Si el usuario no está activo (y no es admin), cerrar sesión
        if ($rol !== 'administrador' && $user->estado !== 'activo') {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login.form', $rol)
                ->withErrors(['email' => 'Tu cuenta está pendiente de aprobación o ha sido desactivada.']);
        }

        // Verificar que el rol coincida con la sección que intenta acceder
        $tieneRol = match ($rol) {
            'administrador' => $user->isAdmin(),
            'caficultor'    => $user->isCaficultor(),
            'comprador'     => $user->isComprador(),
            default         => false,
        };

        if (!$tieneRol) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}
