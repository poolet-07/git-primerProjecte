<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Familia;
use App\Models\Foto;
use App\Models\Metge;
use App\Models\Servei;
use App\Models\Solicitud;
use App\Models\Trobada;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    private int $contador = 0;

    private function admin(): Administrador
    {
        return Administrador::create([
            'user' => 'admin',
            'correu' => 'admin@lald.local',
            'pwd' => Hash::make('secret123'),
        ]);
    }

    private function familia(bool $actiu = true): Familia
    {
        $this->contador++;

        $usuari = Usuari::create([
            'nom' => "Família {$this->contador}",
            'correu' => "familia{$this->contador}@lald.local",
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000001',
            'rol' => 'familia',
            'actiu' => $actiu,
        ]);

        return Familia::create([
            'user_id' => $usuari->id,
            'poblacio' => 'Barcelona',
            'consent_fotos' => true,
            'consent_whatsapp' => false,
            'consent_dades' => true,
        ]);
    }

    private function metge(bool $actiu = true, bool $comiteExperts = false): Metge
    {
        $this->contador++;

        $usuari = Usuari::create([
            'nom' => "Dr. {$this->contador}",
            'correu' => "metge{$this->contador}@lald.local",
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000002',
            'rol' => 'metge',
            'actiu' => $actiu,
        ]);

        return Metge::create([
            'user_id' => $usuari->id,
            'hospital' => 'Hospital de Prova',
            'comite_experts' => $comiteExperts,
        ]);
    }

    private function solicitud(string $estat, Familia $familia): Solicitud
    {
        $servei = Servei::firstOrCreate(['tipus' => 'Suport psicològic']);

        return Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => $estat,
        ]);
    }

    public function test_el_panel_carga_sin_datos(): void
    {
        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.menu'));

        $response->assertOk();
        $response->assertSee('Panel de control');
        $response->assertSee('Ninguna programada');
    }

    public function test_el_panel_muestra_los_conteos_correctos(): void
    {
        $this->familia(actiu: true);
        $familiaSolicitant = $this->familia(actiu: true);
        $this->familia(actiu: false);

        $this->metge(actiu: true, comiteExperts: true);
        $this->metge(actiu: true, comiteExperts: true);
        $this->metge(actiu: true, comiteExperts: false);
        $this->metge(actiu: false, comiteExperts: true);

        $this->solicitud('pendent', $familiaSolicitant);
        $this->solicitud('pendent', $familiaSolicitant);
        $this->solicitud('tramitada', $familiaSolicitant);
        $this->solicitud('tancada', $familiaSolicitant);

        Trobada::create(['data' => '2000-01-01', 'hora' => '10:00', 'ciutat' => 'Trobada pasada', 'descripcio' => 'd', 'pdf_info' => 'x.pdf']);
        Trobada::create(['data' => '2999-05-05', 'hora' => '10:00', 'ciutat' => 'Girona', 'descripcio' => 'd', 'pdf_info' => 'x.pdf']);
        Trobada::create(['data' => '2999-01-01', 'hora' => '10:00', 'ciutat' => 'Lleida', 'descripcio' => 'd', 'pdf_info' => 'x.pdf']);

        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.menu'));

        $response->assertOk();

        $datos = $response->original->getData();

        $this->assertSame(2, $datos['familiesActivesCount']);
        $this->assertSame(3, $datos['metgesActiusCount']);
        $this->assertSame(2, $datos['metgesComiteCount']);
        $this->assertSame(2, $datos['solicitudsPendents']);
        $this->assertSame('Lleida', $datos['properaTrobada']->ciutat);
    }

    public function test_el_grafico_de_consentimientos_distingue_sin_familias_de_familias_sin_consentir(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin, 'admin')->get(route('admin.menu'));
        $datosSinFamilias = $response->original->getData();

        $this->assertSame(0, $datosSinFamilias['familiesCount']);

        $usuari = Usuari::create([
            'nom' => 'Família sin consentir',
            'correu' => 'sinconsentir@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000001',
            'rol' => 'familia',
            'actiu' => true,
        ]);

        Familia::create([
            'user_id' => $usuari->id,
            'poblacio' => 'Lleida',
            'consent_fotos' => false,
            'consent_whatsapp' => false,
            'consent_dades' => false,
        ]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.menu'));
        $datosConFamilias = $response->original->getData();

        $this->assertSame(1, $datosConFamilias['familiesCount']);
        $this->assertSame(0, $datosConFamilias['consentiments']['Fotos']);
        $this->assertSame(0, $datosConFamilias['consentiments']['WhatsApp']);
        $this->assertSame(0, $datosConFamilias['consentiments']['Dades']);
    }

    public function test_el_carrusel_no_aparece_sin_fotos(): void
    {
        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.menu'));

        $response->assertOk();
        $response->assertDontSee('class="hero"', false);
    }

    public function test_el_hero_muestra_las_ultimas_fotos_de_las_trobades(): void
    {
        $trobada = Trobada::create(['data' => '2026-05-05', 'hora' => '10:00', 'ciutat' => 'Girona', 'descripcio' => 'd', 'pdf_info' => 'x.pdf']);
        Foto::create(['trob_id' => $trobada->trob_id, 'ruta' => 'fotos/1/foto.jpg']);

        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.menu'));

        $response->assertOk();
        $response->assertSee('class="hero"', false);
        $response->assertSee('Girona');
    }

    public function test_un_invitado_no_puede_acceder_al_panel(): void
    {
        $response = $this->get(route('admin.menu'));

        $response->assertRedirect(route('login'));
    }
}
