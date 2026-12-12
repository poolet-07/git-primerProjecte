<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Familia;
use App\Models\Metge;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminGestionaMetgesIFamiliesTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function admin(): Administrador
    {
        return Administrador::firstOrCreate(
            ['correu' => 'admin@lald.local'],
            ['user' => 'admin', 'pwd' => Hash::make('secret123')],
        );
    }

    private function crearMetge(bool $comiteExperts = false, bool $actiu = true): Metge
    {
        $usuari = Usuari::create([
            'nom' => 'Dr. Prova',
            'correu' => 'metge@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000000',
            'rol' => 'metge',
            'actiu' => $actiu,
        ]);

        return Metge::create([
            'user_id' => $usuari->id,
            'hospital' => 'Hospital Inicial',
            'comite_experts' => $comiteExperts,
        ]);
    }

    private function crearFamilia(bool $actiu = true): Familia
    {
        $usuari = Usuari::create([
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000001',
            'rol' => 'familia',
            'actiu' => $actiu,
        ]);

        return Familia::create([
            'user_id' => $usuari->id,
            'poblacio' => 'Barcelona',
        ]);
    }

    public function test_admin_ve_el_listado_de_metges(): void
    {
        $this->crearMetge();

        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.metges.index'));

        $response->assertOk();
        $response->assertSee('metge@lald.local');
    }

    public function test_admin_edita_un_metge_y_marca_comite_experts(): void
    {
        $metge = $this->crearMetge(comiteExperts: false);

        $response = $this->actingAs($this->admin(), 'admin')->put(route('admin.metges.update', $metge), [
            'nom' => 'Dr. Prova',
            'correu' => 'metge@lald.local',
            'telefon' => '600000000',
            'hospital' => 'Hospital Nuevo',
            'comite_experts' => '1',
        ]);

        $response->assertRedirect(route('admin.metges.index'));

        $metge->refresh();
        $this->assertSame('Hospital Nuevo', $metge->hospital);
        $this->assertTrue($metge->comite_experts);
    }

    public function test_admin_puede_activar_y_desactivar_un_metge(): void
    {
        $metge = $this->crearMetge(actiu: true);

        $this->actingAs($this->admin(), 'admin')->patch(route('admin.metges.toggle-actiu', $metge));
        $this->assertFalse($metge->usuari->fresh()->actiu);

        $this->actingAs($this->admin(), 'admin')->patch(route('admin.metges.toggle-actiu', $metge));
        $this->assertTrue($metge->usuari->fresh()->actiu);
    }

    public function test_un_metge_no_puede_editar_su_propio_comite_experts(): void
    {
        $metge = $this->crearMetge(comiteExperts: false);

        $response = $this->actingAs($metge->usuari, 'usuari')->put(route('admin.metges.update', $metge), [
            'nom' => 'Dr. Prova',
            'correu' => 'metge@lald.local',
            'telefon' => '600000000',
            'hospital' => 'Hospital Nuevo',
            'comite_experts' => '1',
        ]);

        $response->assertRedirect(route('login'));

        $metge->refresh();
        $this->assertFalse($metge->comite_experts);
    }

    public function test_admin_ve_el_listado_de_families(): void
    {
        $this->crearFamilia();

        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.families.index'));

        $response->assertOk();
        $response->assertSee('familia@lald.local');
    }

    public function test_cambiar_un_consentimiento_actualiza_su_at(): void
    {
        Carbon::setTestNow('2026-01-01 10:00:00');

        $familia = $this->crearFamilia();

        $response = $this->actingAs($this->admin(), 'admin')->put(route('admin.families.update', $familia), [
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'telefon' => '600000001',
            'poblacio' => 'Barcelona',
            'consent_fotos' => '1',
        ]);

        $response->assertRedirect(route('admin.families.index'));

        $familia->refresh();
        $this->assertTrue($familia->consent_fotos);
        $this->assertTrue($familia->consent_fotos_at->equalTo(Carbon::parse('2026-01-01 10:00:00')));

        // los que no se tocaron siguen en su estado "nunca dado"
        $this->assertFalse($familia->consent_whatsapp);
        $this->assertNull($familia->consent_whatsapp_at);
    }

    public function test_no_cambiar_un_consentimiento_no_toca_su_at(): void
    {
        Carbon::setTestNow('2026-01-01 10:00:00');
        $familia = $this->crearFamilia();

        $this->actingAs($this->admin(), 'admin')->put(route('admin.families.update', $familia), [
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'telefon' => '600000001',
            'poblacio' => 'Barcelona',
            'consent_fotos' => '1',
        ]);

        $familia->refresh();
        $primerCambio = $familia->consent_fotos_at;
        $this->assertNotNull($primerCambio);

        // segundo envío un día después, mismo valor: no debería tocar el _at
        Carbon::setTestNow('2026-01-02 10:00:00');

        $this->actingAs($this->admin(), 'admin')->put(route('admin.families.update', $familia), [
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'telefon' => '600000001',
            'poblacio' => 'Barcelona',
            'consent_fotos' => '1',
        ]);

        $familia->refresh();
        $this->assertTrue($familia->consent_fotos_at->equalTo($primerCambio));
    }

    public function test_retirar_un_consentimiento_actualiza_su_at(): void
    {
        Carbon::setTestNow('2026-01-01 10:00:00');
        $familia = $this->crearFamilia();

        $this->actingAs($this->admin(), 'admin')->put(route('admin.families.update', $familia), [
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'telefon' => '600000001',
            'poblacio' => 'Barcelona',
            'consent_fotos' => '1',
        ]);

        $familia->refresh();
        $fechaActivacion = $familia->consent_fotos_at;

        // retira el consentimiento un día después (no se envía el checkbox)
        Carbon::setTestNow('2026-01-02 10:00:00');

        $this->actingAs($this->admin(), 'admin')->put(route('admin.families.update', $familia), [
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'telefon' => '600000001',
            'poblacio' => 'Barcelona',
        ]);

        $familia->refresh();
        $this->assertFalse($familia->consent_fotos);
        $this->assertTrue($familia->consent_fotos_at->equalTo(Carbon::parse('2026-01-02 10:00:00')));
        $this->assertTrue($familia->consent_fotos_at->greaterThan($fechaActivacion));
    }

    public function test_admin_puede_activar_y_desactivar_una_familia(): void
    {
        $familia = $this->crearFamilia(actiu: true);

        $this->actingAs($this->admin(), 'admin')->patch(route('admin.families.toggle-actiu', $familia));
        $this->assertFalse($familia->usuari->fresh()->actiu);

        $this->actingAs($this->admin(), 'admin')->patch(route('admin.families.toggle-actiu', $familia));
        $this->assertTrue($familia->usuari->fresh()->actiu);
    }
}
