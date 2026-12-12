<?php

namespace App\Http\Controllers;

use App\Models\Servei;
use App\Models\Solicitud;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SolicitudController extends Controller
{
    /**
     * Listado de todas las solicitudes, para el admin.
     */
    public function index(): View
    {
        $solicituds = Solicitud::with(['servei', 'familia.usuari'])->latest('created_at')->get();

        return view('admin.solicituds.index', ['solicituds' => $solicituds]);
    }

    /**
     * Cambio de estado de una solicitud, para el admin.
     */
    public function update(Request $request, Solicitud $solicitud): RedirectResponse
    {
        $validated = $request->validate([
            'estat' => ['required', 'in:pendent,tramitada,tancada'],
        ]);

        $solicitud->update($validated);

        return redirect()->route('admin.solicituds.index')->with('status', 'Sol·licitud actualitzada correctament.');
    }

    /**
     * Listado de las solicitudes de la familia con sesión iniciada.
     */
    public function indexFamilia(): View
    {
        $solicituds = Solicitud::with('servei')
            ->where('fam_id', Auth::guard('usuari')->id())
            ->latest('created_at')
            ->get();

        return view('familia.solicituds.index', ['solicituds' => $solicituds]);
    }

    /**
     * Formulario de alta de una solicitud, para la familia.
     */
    public function createFamilia(): View
    {
        return view('familia.solicituds.create', ['serveis' => $this->serveis()]);
    }

    /**
     * Alta de una solicitud de la familia con sesión iniciada.
     */
    public function storeFamilia(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'servei_id' => ['required', 'exists:serveis,servei_id'],
            'observacions' => ['nullable', 'string', 'max:1000'],
        ]);

        Solicitud::create([
            'fam_id' => Auth::guard('usuari')->id(),
            'servei_id' => $validated['servei_id'],
            'observacions' => $validated['observacions'] ?? null,
            'estat' => 'pendent',
        ]);

        return redirect()->route('familia.solicituds.index')->with('status', 'Sol·licitud enviada correctament.');
    }

    private function serveis(): Collection
    {
        return Servei::all();
    }
}
