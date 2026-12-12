<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        return view('admin.administradors.index', ['admins' => $admins]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.administradors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user' => ['required', 'string', 'max:50', Rule::unique('administradors', 'user')],
            'correu' => ['required', 'email', 'max:255', Rule::unique('administradors', 'correu')],
            'pwd' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        Administrador::create([
            'user' => $validated['user'],
            'correu' => $validated['correu'],
            'pwd' => Hash::make($validated['pwd']),
        ]);

        return redirect()->route('admin.administradors.index')->with('status', 'Administrador creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $admin = Administrador::findOrFail($id);

        return view('admin.administradors.show', [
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
            return redirect()->route('admin.administradors.show', $admin)
                ->withErrors(['admin' => 'No puedes editar tu propio usuario.']);
        }

        return view('admin.administradors.edit', ['admin' => $admin]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $admin = Administrador::findOrFail($id);

        if ($this->esAdminActual($admin)) {
            return redirect()->route('admin.administradors.show', $admin)
                ->withErrors(['admin' => 'No puedes modificar tu propio usuario.']);
        }

        $validated = $request->validate([
            'pwd' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $admin->pwd = Hash::make($validated['pwd']);
        $admin->save();

        return redirect()->route('admin.administradors.index')->with('status', 'Administrador actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $admin = Administrador::findOrFail($id);

        if ($this->esAdminActual($admin)) {
            return redirect()->route('admin.administradors.show', $admin)
                ->withErrors(['admin' => 'No puedes eliminar tu propio usuario.']);
        }

        $admin->delete();

        return redirect()->route('admin.administradors.index')->with('status', 'Administrador eliminado correctamente.');
    }

    private function esAdminActual(Administrador $admin): bool
    {
        return (int) Auth::guard('admin')->id() === (int) $admin->id;
    }
}
