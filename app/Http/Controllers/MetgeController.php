<?php

namespace App\Http\Controllers;

use App\Models\Metge;
use App\Models\Usuari;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MetgeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $metges = Metge::with('usuari')->get();

        return view('admin.metges.index', ['metges' => $metges]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.metges.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'correu' => ['required', 'email', 'max:255', 'unique:usuaris,correu'],
            'pwd' => ['required', 'string', 'min:8', 'max:255'],
            'telefon' => ['required', 'string', 'max:20'],
            'hospital' => ['required', 'string', 'max:255'],
            'comite_experts' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $usuari = Usuari::create([
                'nom' => $validated['nom'],
                'correu' => $validated['correu'],
                'pwd' => Hash::make($validated['pwd']),
                'telefon' => $validated['telefon'],
                'rol' => 'metge',
                'actiu' => true,
            ]);

            Metge::create([
                'user_id' => $usuari->id,
                'hospital' => $validated['hospital'],
                'comite_experts' => $validated['comite_experts'] ?? false,
            ]);
        });

        return redirect()->route('admin.metges.index')->with('status', 'Médico creado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Metge $metge): View
    {
        return view('admin.metges.edit', ['metge' => $metge->load('usuari')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Metge $metge): RedirectResponse
    {
        $usuari = $metge->usuari;

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'correu' => ['required', 'email', 'max:255', Rule::unique('usuaris', 'correu')->ignore($usuari->id)],
            'telefon' => ['required', 'string', 'max:20'],
            'hospital' => ['required', 'string', 'max:255'],
            'comite_experts' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($usuari, $metge, $validated) {
            $usuari->update([
                'nom' => $validated['nom'],
                'correu' => $validated['correu'],
                'telefon' => $validated['telefon'],
            ]);

            $metge->update([
                'hospital' => $validated['hospital'],
                'comite_experts' => $validated['comite_experts'] ?? false,
            ]);
        });

        return redirect()->route('admin.metges.index')->with('status', 'Médico actualizado correctamente.');
    }

    /**
     * Activar o desactivar el usuari asociado a este médico.
     */
    public function toggleActiu(Metge $metge): RedirectResponse
    {
        $usuari = $metge->usuari;
        $usuari->actiu = ! $usuari->actiu;
        $usuari->save();

        return redirect()->route('admin.metges.index')->with('status', 'Estado actualizado correctamente.');
    }
}
