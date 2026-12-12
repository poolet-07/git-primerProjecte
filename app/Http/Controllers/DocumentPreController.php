<?php

namespace App\Http\Controllers;

use App\Models\DocumentPre;
use App\Models\Presentacio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentPreController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Presentacio $presentacio): RedirectResponse
    {
        $validated = $request->validate([
            'tipus' => ['required', 'in:presentacio,acta,ordre_del_dia'],
            'fitxer' => ['required', 'file', 'max:20480'],
        ]);

        $fitxer = $validated['fitxer'];
        $ruta = $fitxer->store("documents_pre/{$presentacio->pre_id}", 'local');

        DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => $validated['tipus'],
            'ruta' => $ruta,
            'nom_original' => $fitxer->getClientOriginalName(),
        ]);

        return redirect()->route('admin.presentacions.show', $presentacio)->with('status', 'Documento subido correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DocumentPre $documentPre): RedirectResponse
    {
        $presentacio = $documentPre->presentacio;

        Storage::disk('local')->delete($documentPre->ruta);
        $documentPre->delete();

        return redirect()->route('admin.presentacions.show', $presentacio)->with('status', 'Documento eliminado correctamente.');
    }

    /**
     * Download the specified resource, si el usuario tiene permiso.
     */
    public function download(DocumentPre $documentPre): View|StreamedResponse
    {
        if (! $this->potVeureDocumentacio()) {
            if ($this->esMetgeSenseComite()) {
                return view('metge.presentacions.reservada');
            }

            abort(403);
        }

        return Storage::disk('local')->download($documentPre->ruta, $documentPre->nom_original);
    }
}
