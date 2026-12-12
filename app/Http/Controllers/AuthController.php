<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'correu' => ['required', 'email'],
            'pwd' => ['required', 'string'],
        ]);

        // La clave "password" es la que Laravel usa internamente para construir la
        // consulta y comparar el hash, aunque la columna real se llame "pwd".
        $credentials = [
            'correu' => $validated['correu'],
            'password' => $validated['pwd'],
        ];

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.menu');
        }

        $usuariGuard = Auth::guard('usuari');
        $usuariProvider = $usuariGuard->getProvider();
        $usuari = $usuariProvider->retrieveByCredentials($credentials);

        if ($usuari && $usuariProvider->validateCredentials($usuari, $credentials)) {
            if (! $usuari->actiu) {
                return back()->withErrors([
                    'correu' => "El teu compte està desactivat. Contacta amb l'associació.",
                ])->onlyInput('correu');
            }

            $usuariGuard->login($usuari);
            $request->session()->regenerate();

            return redirect()->route($usuari->rol === 'metge' ? 'metge.menu' : 'familia.menu');
        }

        return back()->withErrors([
            'correu' => 'Correu o contrasenya incorrectes.',
        ])->onlyInput('correu');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('usuari')->check()) {
            Auth::guard('usuari')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
