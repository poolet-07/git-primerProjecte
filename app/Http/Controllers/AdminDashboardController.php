<?php

namespace App\Http\Controllers;

use App\Models\Familia;
use App\Models\Foto;
use App\Models\Metge;
use App\Models\Solicitud;
use App\Models\Trobada;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    private const ESTATS = [
        'pendent' => 'Pendiente',
        'tramitada' => 'Tramitada al profesional',
        'tancada' => 'Cerrada',
    ];

    public function index(): View
    {
        $solicituds = Solicitud::with('servei')->get();
        $families = Familia::with('usuari')->get();
        $metges = Metge::with('usuari')->get();

        $familiesActives = $families->filter(fn (Familia $familia) => $familia->usuari->actiu);
        $metgesActius = $metges->filter(fn (Metge $metge) => $metge->usuari->actiu);

        $solicitudsPerEstat = collect(self::ESTATS)->mapWithKeys(
            fn (string $etiqueta, string $estat) => [$estat => $solicituds->where('estat', $estat)->count()]
        );

        $solicitudsPerServei = $solicituds
            ->groupBy(fn (Solicitud $solicitud) => $solicitud->servei->tipus)
            ->map->count();

        $consentiments = [
            'Fotos' => $families->where('consent_fotos', true)->count(),
            'WhatsApp' => $families->where('consent_whatsapp', true)->count(),
            'Dades' => $families->where('consent_dades', true)->count(),
        ];

        $properaTrobada = Trobada::whereDate('data', '>=', Carbon::today())
            ->orderBy('data')
            ->orderBy('hora')
            ->first();

        $ultimesFotos = Foto::with('trobada')->latest('foto_id')->take(10)->get();

        return view('admin.dashboard', [
            'solicitudsPendents' => $solicitudsPerEstat->get('pendent', 0),
            'familiesActivesCount' => $familiesActives->count(),
            'familiesCount' => $families->count(),
            'metgesActiusCount' => $metgesActius->count(),
            'metgesComiteCount' => $metgesActius->where('comite_experts', true)->count(),
            'properaTrobada' => $properaTrobada,
            'estatsEtiquetes' => self::ESTATS,
            'solicitudsPerEstat' => $solicitudsPerEstat,
            'solicitudsPerServei' => $solicitudsPerServei,
            'solicitudsPerMes' => $this->solicitudsPerMes($solicituds),
            'consentiments' => $consentiments,
            'ultimesFotos' => $ultimesFotos,
        ]);
    }

    /**
     * Número de solicitudes por mes en los últimos 8 meses, con los meses sin
     * ninguna solicitud también presentes (a cero), en orden cronológico.
     * La clave es la etiqueta a mostrar (mm/aaaa).
     *
     * @return Collection<string, int>
     */
    private function solicitudsPerMes(Collection $solicituds): Collection
    {
        $conteigPerMes = $solicituds
            ->groupBy(fn (Solicitud $solicitud) => $solicitud->created_at->format('Y-m'))
            ->map->count();

        return collect(range(7, 0))->mapWithKeys(function (int $mesosAtras) use ($conteigPerMes) {
            $data = Carbon::today()->subMonths($mesosAtras);

            return [$data->format('m/Y') => $conteigPerMes->get($data->format('Y-m'), 0)];
        });
    }
}
