<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Trobada;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FotoController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Trobada $trobada): RedirectResponse
    {
        $validated = $request->validate([
            'fitxer' => ['required', 'image', 'max:20480'],
        ]);

        $ruta = $validated['fitxer']->store("fotos/{$trobada->trob_id}", 'local');

        Foto::create([
            'trob_id' => $trobada->trob_id,
            'ruta' => $ruta,
        ]);

        return redirect()->route('admin.trobades.show', $trobada)->with('status', 'Foto subida correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Foto $foto): RedirectResponse
    {
        $trobada = $foto->trobada;

        Storage::disk('local')->delete($foto->ruta);
        $foto->delete();

        return redirect()->route('admin.trobades.show', $trobada)->with('status', 'Foto eliminada correctamente.');
    }

    /**
     * Download the specified resource, si el usuario tiene una sesión iniciada.
     */
    public function download(Foto $foto): StreamedResponse
    {
        return Storage::disk('local')->download($foto->ruta);
    }
}
