<?php

namespace App\Http\Controllers;

use App\Models\Familia;
use App\Models\Pacient;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PacientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $pacients = Pacient::with('familia.usuari')->get();

        return view('admin.pacients.index', ['pacients' => $pacients]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.pacients.create', ['families' => $this->families()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validarDatos($request);

        Pacient::create($validated);

        return redirect()->route('admin.pacients.index')->with('status', 'Paciente creado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pacient $pacient): View
    {
        return view('admin.pacients.edit', [
            'pacient' => $pacient,
            'families' => $this->families(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pacient $pacient): RedirectResponse
    {
        $validated = $this->validarDatos($request);

        $pacient->update($validated);

        return redirect()->route('admin.pacients.index')->with('status', 'Paciente actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pacient $pacient): RedirectResponse
    {
        $pacient->delete();

        return redirect()->route('admin.pacients.index')->with('status', 'Paciente eliminado correctamente.');
    }

    /**
     * @return array{fam_id: int, nom: string, data_naix: string}
     */
    private function validarDatos(Request $request): array
    {
        return $request->validate([
            'fam_id' => ['required', 'exists:families,user_id'],
            'nom' => ['required', 'string', 'max:100'],
            'data_naix' => ['required', 'date'],
        ]);
    }

    private function families(): Collection
    {
        return Familia::with('usuari')->get();
    }
}
