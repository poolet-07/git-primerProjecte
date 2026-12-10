<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdministradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $admins = Administrador::query()->orderBy('id')->get();

        return view('adminLlistat', ['admins' => $admins]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('formAdmin');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user' => ['required', 'string', 'max:50', Rule::unique('administradors', 'user')],
            'pwd' => ['required', 'string', 'max:255'],
        ]);

        Administrador::create([
            'user' => $validated['user'],
            'pwd' => Hash::make($validated['pwd']),
        ]);

        return redirect()->route('admin.index')->with('status', 'Administrador creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $admin = Administrador::findOrFail($id);

        return view('adminShow', [
            'admin' => $admin,
            'esPropioAdmin' => $this->esAdminActual($admin),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View|RedirectResponse
    {
        $admin = Administrador::findOrFail($id);

        if ($this->esAdminActual($admin)) {
            return redirect()->route('admin.show', $admin)
                ->withErrors(['admin' => 'No puedes editar tu propio usuario.']);
        }

        return view('formAdminEdit', ['admin' => $admin]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $admin = Administrador::findOrFail($id);

        if ($this->esAdminActual($admin)) {
            return redirect()->route('admin.show', $admin)
                ->withErrors(['admin' => 'No puedes modificar tu propio usuario.']);
        }

        $validated = $request->validate([
            'pwd' => ['required', 'string', 'max:255'],
        ]);

        $admin->pwd = Hash::make($validated['pwd']);
        $admin->save();

        return redirect()->route('admin.index')->with('status', 'Administrador actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $admin = Administrador::findOrFail($id);

        if ($this->esAdminActual($admin)) {
            return redirect()->route('admin.show', $admin)
                ->withErrors(['admin' => 'No puedes eliminar tu propio usuario.']);
        }

        $admin->delete();

        return redirect()->route('admin.index')->with('status', 'Administrador eliminado correctamente.');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'usuario' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = Administrador::where('user', $request->input('usuario'))->first();

        if ($admin && Hash::check($request->input('password'), $admin->pwd)) {
            $request->session()->regenerate();
            $request->session()->put([
                'admin_id' => $admin->id,
                'admin_user' => $admin->user,
            ]);

            return redirect()->route('menu');
        }

        return back()->withErrors([
            'usuario' => 'Usuario o contraseña incorrectos.',
        ])->onlyInput('usuario');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_id', 'admin_user']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function esAdminActual(Administrador $admin): bool
    {
        return (int) session('admin_id') === (int) $admin->id;
    }
}
