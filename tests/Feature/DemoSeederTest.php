<?php

namespace Tests\Feature;

use App\Models\DocumentPre;
use App\Models\Familia;
use App\Models\Metge;
use App\Models\Pacient;
use App\Models\Presentacio;
use App\Models\Publicacio;
use App\Models\Solicitud;
use App\Models\Usuari;
use Database\Seeders\DemoSeeder;
use Database\Seeders\ServeiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    private function ejecutar(): void
    {
        Storage::fake('local');

        (new ServeiSeeder)->run();
        (new DemoSeeder)->run();
    }

    public function test_el_seeder_crea_las_familias_con_sus_pacientes_y_consentimientos(): void
    {
        $this->ejecutar();

        $familias = Familia::with(['usuari', 'pacients'])->get();

        $this->assertCount(12, $familias);
        $this->assertSame(2, $familias->filter(fn (Familia $f) => ! $f->usuari->actiu)->count());
        $this->assertTrue($familias->every(fn (Familia $f) => $f->pacients->count() >= 1 && $f->pacients->count() <= 2));

        $this->assertTrue($familias->contains(fn (Familia $f) => $f->consent_fotos === true));
        $this->assertTrue($familias->contains(fn (Familia $f) => $f->consent_fotos === false));
        $this->assertTrue($familias->every(fn (Familia $f) => $f->consent_fotos_at !== null
            && $f->consent_whatsapp_at !== null
            && $f->consent_dades_at !== null));
    }

    public function test_el_seeder_crea_los_medicos_con_su_comite_y_su_inactivo(): void
    {
        $this->ejecutar();

        $metges = Metge::with('usuari')->get();

        $this->assertCount(8, $metges);
        $this->assertSame(3, $metges->where('comite_experts', true)->count());
        $this->assertSame(1, $metges->filter(fn (Metge $m) => ! $m->usuari->actiu)->count());
        $this->assertSame(8, $metges->pluck('hospital')->unique()->count());
    }

    public function test_el_seeder_crea_cuarenta_solicitudes_repartidas_en_los_ultimos_ocho_meses(): void
    {
        $this->ejecutar();

        $solicituds = Solicitud::all();

        $this->assertCount(40, $solicituds);
        $this->assertGreaterThanOrEqual(2, $solicituds->pluck('estat')->unique()->count());

        $mesMasAntiguo = now()->subMonths(7)->startOfMonth();
        $this->assertTrue($solicituds->every(fn (Solicitud $s) => $s->created_at->greaterThanOrEqualTo($mesMasAntiguo)));
    }

    public function test_el_seeder_crea_ocho_publicaciones_de_2019_a_2026_en_revistas_distintas(): void
    {
        $this->ejecutar();

        $publicacions = Publicacio::all();

        $this->assertCount(8, $publicacions);
        $this->assertSame(8, $publicacions->pluck('revista')->unique()->count());
        $this->assertSame(2019, $publicacions->min('any'));
        $this->assertSame(2026, $publicacions->max('any'));
    }

    public function test_los_autores_de_las_publicaciones_no_llevan_tratamientos_ni_sufijos(): void
    {
        $this->ejecutar();

        $marcadores = ['Sr.', 'Sra.', 'Srta.', 'Dña', 'Dr.', 'Dra.', 'Lic.', 'Ing.', 'Hijo', 'Segundo', 'Tercero'];

        Publicacio::all()->each(function (Publicacio $publicacio) use ($marcadores) {
            foreach ($marcadores as $marcador) {
                $this->assertStringNotContainsString($marcador, $publicacio->autor);
            }

            // Nombre y al menos un apellido.
            $this->assertGreaterThanOrEqual(2, count(explode(' ', $publicacio->autor)));
        });
    }

    public function test_los_comentarios_de_las_solicitudes_son_coherentes_con_su_servicio(): void
    {
        $this->ejecutar();

        $metodo = new \ReflectionMethod(DemoSeeder::class, 'comentarisPerServei');

        Solicitud::with('servei')->whereNotNull('observacions')->get()->each(function (Solicitud $solicitud) use ($metodo) {
            $comentarisValids = $metodo->invoke(new DemoSeeder, $solicitud->servei->tipus);

            $this->assertContains($solicitud->observacions, $comentarisValids);
        });
    }

    public function test_el_seeder_crea_tres_presentaciones_con_al_menos_dos_con_los_tres_tipos_de_documento(): void
    {
        $this->ejecutar();

        $presentacions = Presentacio::with('documents_pre')->get();

        $this->assertCount(3, $presentacions);

        $conTresTipos = $presentacions->filter(
            fn (Presentacio $p) => $p->documents_pre->pluck('tipus')->sort()->values()->all()
                === ['acta', 'ordre_del_dia', 'presentacio']
        );

        $this->assertGreaterThanOrEqual(2, $conTresTipos->count());

        $presentacions->each(function (Presentacio $presentacio) {
            $presentacio->documents_pre->each(function ($document) {
                Storage::disk('local')->assertExists($document->ruta);
            });
        });
    }

    public function test_el_seeder_es_idempotente(): void
    {
        $this->ejecutar();
        (new DemoSeeder)->run();

        $this->assertSame(12, Usuari::where('rol', 'familia')->where('correu', 'like', 'demo.%')->count());
        $this->assertSame(8, Usuari::where('rol', 'metge')->where('correu', 'like', 'demo.%')->count());
        $this->assertSame(40, Solicitud::count());
        $this->assertSame(8, Publicacio::count());
        $this->assertSame(3, Presentacio::count());
        $this->assertSame(7, DocumentPre::count());
        $this->assertGreaterThanOrEqual(12, Pacient::count());
    }
}
