<?php

namespace App\Http\Controllers;

use App\Mail\PublicacionsCompartides;
use App\Models\Metge;
use App\Models\Publicacio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PublicacioController extends Controller
{
    public function index(): View
    {
        return view('admin.publicacions.index', [
            'publicacions' => Publicacio::orderByDesc('any')->get(),
            'metges' => Metge::with('usuari')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.publicacions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Publicacio::create($this->validarDatos($request));

        return redirect()->route('admin.publicacions.index')->with('status', 'Publicación creada correctamente.');
    }

    public function edit(Publicacio $publicacio): View
    {
        return view('admin.publicacions.edit', ['publicacio' => $publicacio]);
    }

    public function update(Request $request, Publicacio $publicacio): RedirectResponse
    {
        $publicacio->update($this->validarDatos($request));

        return redirect()->route('admin.publicacions.index')->with('status', 'Publicación actualizada correctamente.');
    }

    public function destroy(Publicacio $publicacio): RedirectResponse
    {
        $publicacio->delete();

        return redirect()->route('admin.publicacions.index')->with('status', 'Publicación eliminada correctamente.');
    }

    public function enviar(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'publicacions' => ['required', 'array', 'min:1'],
            'publicacions.*' => ['exists:publicacions,pub_id'],
            'metges' => ['required', 'array', 'min:1'],
            'metges.*' => ['exists:metges,user_id'],
        ]);

        $publicacions = Publicacio::whereIn('pub_id', $validated['publicacions'])->get();
        $metges = Metge::with('usuari')->whereIn('user_id', $validated['metges'])->get();

        foreach ($metges as $metge) {
            Mail::to($metge->usuari->correu)->send(new PublicacionsCompartides($publicacions));
        }

        return redirect()->route('admin.publicacions.index')->with('status', 'Publicaciones enviadas correctamente.');
    }

    public function indexMetge(): View
    {
        return view('metge.publicacions.index', [
            'publicacions' => Publicacio::orderByDesc('any')->get(),
        ]);
    }

    private function validarDatos(Request $request): array
    {
        return $request->validate([
            'any' => ['required', 'integer', 'min:1900', 'max:'.date('Y')],
            'autor' => ['required', 'string', 'max:100'],
            'titol' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:2048'],
            'revista' => ['required', 'string', 'max:150'],
        ]);
    }
}
