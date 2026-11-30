<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next){
        // Si NO existe 'admin_id' en la sesión, lo expulsamos al login
        if (!$request->session()->has('admin_id')) {
            return redirect('/')->withErrors([
                'usuario' => 'Debes iniciar sesión para acceder.',
            ]);
        }

        // Si SÍ está logueado, le dejamos pasar a la página
        return $next($request);
    }
}
