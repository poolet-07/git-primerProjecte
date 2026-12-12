<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    /**
     * Si el usuario autenticado puede acceder a la documentación de las
     * presentaciones: administrador, o médico miembro del Comité de Expertos.
     */
    protected function potVeureDocumentacio(): bool
    {
        if (Auth::guard('admin')->check()) {
            return true;
        }

        $usuari = Auth::guard('usuari')->user();

        return $usuari !== null
            && $usuari->rol === 'metge'
            && $usuari->metge?->comite_experts === true;
    }

    /**
     * Si el usuario autenticado es un médico que no pertenece al Comité de Expertos.
     */
    protected function esMetgeSenseComite(): bool
    {
        $usuari = Auth::guard('usuari')->user();

        return $usuari !== null && $usuari->rol === 'metge';
    }
}
