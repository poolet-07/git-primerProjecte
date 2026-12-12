<?php

namespace App\Http\Controllers;

use App\Models\Familia;
use App\Models\Usuari;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FamiliaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $families = Familia::with('usuari')->get();

        return view('admin.families.index', ['families' => $families]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.families.create');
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
            'poblacio' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $usuari = Usuari::create([
                'nom' => $validated['nom'],
                'correu' => $validated['correu'],
                'pwd' => Hash::make($validated['pwd']),
                'telefon' => $validated['telefon'],
                'rol' => 'familia',
                'actiu' => true,
            ]);

            Familia::create([
                'user_id' => $usuari->id,
                'poblacio' => $validated['poblacio'],
            ]);
        });

        return redirect()->route('admin.families.index')->with('status', 'Família creada correctament.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Familia $familia): View
    {
        return view('admin.families.edit', ['familia' => $familia->load('usuari')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Familia $familia): RedirectResponse
    {
        $usuari = $familia->usuari;

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'correu' => ['required', 'email', 'max:255', Rule::unique('usuaris', 'correu')->ignore($usuari->id)],
            'telefon' => ['required', 'string', 'max:20'],
            'poblacio' => ['required', 'string', 'max:255'],
            'consent_fotos' => ['sometimes', 'boolean'],
            'consent_whatsapp' => ['sometimes', 'boolean'],
            'consent_dades' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($usuari, $familia, $validated) {
            $usuari->update([
                'nom' => $validated['nom'],
                'correu' => $validated['correu'],
                'telefon' => $validated['telefon'],
            ]);

            $canvis = ['poblacio' => $validated['poblacio']];

            foreach (['consent_fotos', 'consent_whatsapp', 'consent_dades'] as $camp) {
                $nouValor = (bool) ($validated[$camp] ?? false);

                if ($familia->{$camp} !== $nouValor) {
                    $canvis[$camp] = $nouValor;
                    $canvis["{$camp}_at"] = now();
                }
            }

            $familia->update($canvis);
        });

        return redirect()->route('admin.families.index')->with('status', 'Família actualizada correctamente.');
    }

    /**
     * Activar o desactivar el usuari asociado a esta familia.
     */
    public function toggleActiu(Familia $familia): RedirectResponse
    {
        $usuari = $familia->usuari;
        $usuari->actiu = ! $usuari->actiu;
        $usuari->save();

        return redirect()->route('admin.families.index')->with('status', 'Estado actualizado correctamente.');
    }
}
