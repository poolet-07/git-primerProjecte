<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdministradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = Administrador::get();

        return view('adminLlistat',
            [
                'admins' => $admins,
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('formAdmin');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = $request->input('user');
        $pass = $request->input('pwd');
        Administrador::create([
            'user' => $user,
            'pwd' => Hash::make($pass),
        ]);

        return redirect()->route('menu');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $admin = Administrador::find($id);

        return view('adminShow', ['admin' => $admin]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $admin = Administrador::findOrFail($id);

        return view('formAdminEdit', ['admin' => $admin]);
    }

    /**
     * Update the specified resource in storage.f
     */
    public function update(Request $request, string $id)
    {
        $producto = Administrador::findOrFail($id);
        $producto->pwd = $request->input('pwd');
        $producto->save();

        return redirect()->route('admin.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function login(Request $request)
    {
        // 1. Validar los campos que vienen de tu vista Blade
        $request->validate([
            'usuario' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 2. Buscar el administrador por su columna 'user'
        $admin = Administrador::where('user', $request->usuario)->first();

        // 3. Verificar que exista y que la contraseña coincida con el hash 'pwd'
        if ($admin && Hash::check($request->password, $admin->pwd)) {
            // Regenerar sesión por seguridad y guardar los datos del admin
            $request->session()->regenerate();
            $request->session()->put('admin_id', $admin->id);
            $request->session()->put('admin_user', $admin->user);

            return redirect()->route('menu');
        }

        // 4. Si falla, regresar con el error para que lo muestre tu @if ($errors->any())
        return back()->withErrors([
            'usuario' => 'Usuario o contraseña incorrectos.',
        ])->onlyInput('usuario');
    }

    public function logout(Request $request)
    {
        // 1. Borrar los datos del administrador de la sesión
        $request->session()->forget(['admin_id', 'admin_user']);

        // 2. Invalidar la sesión actual y regenerar el token por seguridad
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 3. Redirigir a la pantalla de inicio de sesión
        return redirect('/');
    }
}
