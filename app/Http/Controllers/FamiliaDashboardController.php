<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Models\Trobada;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FamiliaDashboardController extends Controller
{
    private const ESTATS = [
        'pendent' => 'Pendiente',
        'tramitada' => 'Tramitada al profesional',
        'tancada' => 'Cerrada',
    ];

    public function index(): View
    {
        $usuari = Auth::guard('usuari')->user();

        $solicituds = Solicitud::where('fam_id', $usuari->id)->get();

        $ultimesSolicituds = Solicitud::with('servei')
            ->where('fam_id', $usuari->id)
            ->latest('created_at')
            ->take(3)
            ->get();

        $properaTrobada = Trobada::whereDate('data', '>=', Carbon::today())
            ->orderBy('data')
            ->orderBy('hora')
            ->first();

        return view('familia.dashboard', [
            'usuari' => $usuari,
            'estatsEtiquetes' => self::ESTATS,
            'pendents' => $solicituds->where('estat', 'pendent')->count(),
            'tramitades' => $solicituds->where('estat', 'tramitada')->count(),
            'tancades' => $solicituds->where('estat', 'tancada')->count(),
            'ultimesSolicituds' => $ultimesSolicituds,
            'properaTrobada' => $properaTrobada,
        ]);
    }
}
