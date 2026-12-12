<?php

namespace App\Http\Controllers;

use App\Models\Presentacio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PresentacioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $presentacions = Presentacio::withCount(['documents_pre', 'fotos_pre'])->orderByDesc('data')->get();

        return view('admin.presentacions.index', ['presentacions' => $presentacions]);
    }

    /**
     * Listado de presentaciones para médicos (del comité o no).
     */
    public function llistatMetge(): View
    {
        $presentacions = Presentacio::with(['documents_pre', 'fotos_pre'])->orderByDesc('data')->get();

        return view('metge.presentacions.index', [
            'presentacions' => $presentacions,
            'potVeureDocumentacio' => $this->potVeureDocumentacio(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.presentacions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titol' => ['required', 'string', 'max:255'],
            'ponent' => ['required', 'string', 'max:100'],
            'data' => ['required', 'date'],
        ]);

        $presentacio = Presentacio::create($validated);

        return redirect()->route('admin.presentacions.show', $presentacio)->with('status', 'Presentación creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Presentacio $presentacio): View
    {
        return view('admin.presentacions.show', [
            'presentacio' => $presentacio->load(['documents_pre', 'fotos_pre']),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Presentacio $presentacio): View
    {
        return view('admin.presentacions.edit', ['presentacio' => $presentacio]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Presentacio $presentacio): RedirectResponse
    {
        $validated = $request->validate([
            'titol' => ['required', 'string', 'max:255'],
            'ponent' => ['required', 'string', 'max:100'],
            'data' => ['required', 'date'],
        ]);

        $presentacio->update($validated);

        return redirect()->route('admin.presentacions.show', $presentacio)->with('status', 'Presentación actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Presentacio $presentacio): RedirectResponse
    {
        $presentacio->load(['documents_pre', 'fotos_pre']);

        // Primero los archivos del disco: después del borrado en cascada de las
        // filas de documents_pre/fotos_pre ya no sabríamos qué rutas borrar.
        foreach ($presentacio->documents_pre as $document) {
            Storage::disk('local')->delete($document->ruta);
        }

        foreach ($presentacio->fotos_pre as $foto) {
            Storage::disk('local')->delete($foto->ruta);
        }

        $presentacio->delete();

        return redirect()->route('admin.presentacions.index')->with('status', 'Presentación eliminada correctamente.');
    }
}
