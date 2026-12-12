<?php

namespace App\Http\Controllers;

use App\Models\FotoPre;
use App\Models\Presentacio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FotoPreController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Presentacio $presentacio): RedirectResponse
    {
        $validated = $request->validate([
            'fitxer' => ['required', 'image', 'max:20480'],
        ]);

        $ruta = $validated['fitxer']->store("fotos_pre/{$presentacio->pre_id}", 'local');

        FotoPre::create([
            'pre_id' => $presentacio->pre_id,
            'ruta' => $ruta,
        ]);

        return redirect()->route('admin.presentacions.show', $presentacio)->with('status', 'Foto subida correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FotoPre $fotoPre): RedirectResponse
    {
        $presentacio = $fotoPre->presentacio;

        Storage::disk('local')->delete($fotoPre->ruta);
        $fotoPre->delete();

        return redirect()->route('admin.presentacions.show', $presentacio)->with('status', 'Foto eliminada correctamente.');
    }

    /**
     * Download the specified resource, si el usuario tiene permiso.
     */
    public function download(FotoPre $fotoPre): View|StreamedResponse
    {
        if (! $this->potVeureDocumentacio()) {
            if ($this->esMetgeSenseComite()) {
                return view('metge.presentacions.reservada');
            }

            abort(403);
        }

        return Storage::disk('local')->download($fotoPre->ruta);
    }
}
