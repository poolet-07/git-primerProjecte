<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        $usuari = Auth::guard('usuari')->user();

        if (! $usuari || $usuari->rol !== $rol) {
            abort(403);
        }

        return $next($request);
    }
}
