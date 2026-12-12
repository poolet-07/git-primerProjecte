<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    /**
     * Formulario para solicitar el enlace de recuperación.
     */
    public function mostrarFormularioSolicitud(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Envía el enlace de recuperación: primero prueba contra administradors,
     * después contra usuaris, igual que el login con un único formulario.
     */
    public function enviarEnlace(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'correu' => ['required', 'email'],
        ]);

        $estado = Password::broker('administradors')->sendResetLink($validated);

        if ($estado !== Password::RESET_LINK_SENT) {
            $estado = Password::broker('usuaris')->sendResetLink($validated);
        }

        if ($estado === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Te hemos enviado un enlace para restablecer tu contraseña.');
        }

        return back()->withErrors(['correu' => 'No existe ninguna cuenta con ese correo.'])->onlyInput('correu');
    }

    /**
     * Formulario para establecer la nueva contraseña.
     */
    public function mostrarFormularioReset(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'correu' => $request->query('email', ''),
        ]);
    }

    /**
     * Restablece la contraseña: prueba primero contra administradors y
     * después contra usuaris.
     */
    public function restablecer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required'],
            'correu' => ['required', 'email'],
            'pwd' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $credentials = [
            'correu' => $validated['correu'],
            'password' => $validated['pwd'],
            'password_confirmation' => $request->input('pwd_confirmation'),
            'token' => $validated['token'],
        ];

        $callback = function ($user, $password): void {
            $user->pwd = Hash::make($password);
            $user->save();
        };

        $estado = Password::broker('administradors')->reset($credentials, $callback);

        if ($estado !== Password::PASSWORD_RESET) {
            $estado = Password::broker('usuaris')->reset($credentials, $callback);
        }

        if ($estado === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Contraseña actualizada correctamente.');
        }

        return back()->withErrors(['correu' => 'El enlace no es válido o ha caducado.'])->onlyInput('correu');
    }
}
