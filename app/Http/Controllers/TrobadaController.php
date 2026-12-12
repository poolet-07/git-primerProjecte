<?php

namespace App\Http\Controllers;

use App\Models\Trobada;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TrobadaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $trobades = Trobada::withCount('fotos')->orderByDesc('data')->get();

        return view('admin.trobades.index', ['trobades' => $trobades]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.trobades.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'data' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'ciutat' => ['required', 'string', 'max:100'],
            'descripcio' => ['required', 'string'],
            'pdf_info' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $trobada = Trobada::create([
            'data' => $validated['data'],
            'hora' => $validated['hora'],
            'ciutat' => $validated['ciutat'],
            'descripcio' => $validated['descripcio'],
            'pdf_info' => '',
        ]);

        $trobada->update([
            'pdf_info' => $validated['pdf_info']->store("trobades/{$trobada->trob_id}", 'local'),
        ]);

        return redirect()->route('admin.trobades.show', $trobada)->with('status', 'Trobada creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Trobada $trobada): View
    {
        return view('admin.trobades.show', ['trobada' => $trobada->load('fotos')]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trobada $trobada): View
    {
        return view('admin.trobades.edit', ['trobada' => $trobada]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trobada $trobada): RedirectResponse
    {
        $validated = $request->validate([
            'data' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'ciutat' => ['required', 'string', 'max:100'],
            'descripcio' => ['required', 'string'],
            'pdf_info' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        if (isset($validated['pdf_info'])) {
            Storage::disk('local')->delete($trobada->pdf_info);
            $validated['pdf_info'] = $validated['pdf_info']->store("trobades/{$trobada->trob_id}", 'local');
        } else {
            unset($validated['pdf_info']);
        }

        $trobada->update($validated);

        return redirect()->route('admin.trobades.show', $trobada)->with('status', 'Trobada actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trobada $trobada): RedirectResponse
    {
        $trobada->load('fotos');

        // Primero los archivos del disco: después del borrado en cascada de las
        // filas de fotos ya no sabríamos qué rutas borrar.
        Storage::disk('local')->delete($trobada->pdf_info);

        foreach ($trobada->fotos as $foto) {
            Storage::disk('local')->delete($foto->ruta);
        }

        $trobada->delete();

        return redirect()->route('admin.trobades.index')->with('status', 'Trobada eliminada correctamente.');
    }

    /**
     * Download the pdf_info resource, si el usuario tiene una sesión iniciada.
     */
    public function downloadPdf(Trobada $trobada): StreamedResponse
    {
        return Storage::disk('local')->download($trobada->pdf_info);
    }
}
