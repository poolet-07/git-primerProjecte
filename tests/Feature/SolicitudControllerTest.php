<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Familia;
use App\Models\Servei;
use App\Models\Solicitud;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SolicitudControllerTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Administrador
    {
        return Administrador::create([
            'user' => 'admin',
            'correu' => 'admin@lald.local',
            'pwd' => Hash::make('secret123'),
        ]);
    }

    private function familia(string $nom = 'Família Prova', string $correu = 'familia@lald.local'): Familia
    {
        $usuari = Usuari::create([
            'nom' => $nom,
            'correu' => $correu,
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000001',
            'rol' => 'familia',
            'actiu' => true,
        ]);

        return Familia::create([
            'user_id' => $usuari->id,
            'poblacio' => 'Barcelona',
        ]);
    }

    private function servei(string $tipus = 'Suport psicològic'): Servei
    {
        return Servei::create(['tipus' => $tipus]);
    }

    public function test_una_familia_solo_ve_sus_propias_solicitudes(): void
    {
        $familia = $this->familia();
        $otraFamilia = $this->familia('Altra Família', 'altra@lald.local');
        $servei = $this->servei();

        Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'pendent',
            'observacions' => 'Mi solicitud',
        ]);

        Solicitud::create([
            'fam_id' => $otraFamilia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'pendent',
            'observacions' => 'Solicitud de otra familia',
        ]);

        $response = $this->actingAs($familia->usuari, 'usuari')->get(route('familia.solicituds.index'));

        $response->assertOk();
        $response->assertSee('Mi solicitud');
        $response->assertDontSee('Solicitud de otra familia');
    }

    public function test_una_familia_ve_el_formulario_de_alta_con_el_desplegable_de_servicios(): void
    {
        $familia = $this->familia();
        $servei = $this->servei();

        $response = $this->actingAs($familia->usuari, 'usuari')->get(route('familia.solicituds.create'));

        $response->assertOk();
        $response->assertSee($servei->tipus);
    }

    public function test_una_familia_puede_crear_una_solicitud_propia(): void
    {
        $familia = $this->familia();
        $servei = $this->servei();

        $response = $this->actingAs($familia->usuari, 'usuari')->post(route('familia.solicituds.store'), [
            'servei_id' => $servei->servei_id,
            'observacions' => 'Necesito ayuda',
        ]);

        $response->assertRedirect(route('familia.solicituds.index'));

        $this->assertDatabaseHas('solicitud', [
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'pendent',
            'observacions' => 'Necesito ayuda',
        ]);
    }

    public function test_una_familia_no_puede_crear_una_solicitud_a_nombre_de_otra_familia(): void
    {
        $familia = $this->familia();
        $otraFamilia = $this->familia('Altra Família', 'altra@lald.local');
        $servei = $this->servei();

        $response = $this->actingAs($familia->usuari, 'usuari')->post(route('familia.solicituds.store'), [
            'fam_id' => $otraFamilia->user_id,
            'servei_id' => $servei->servei_id,
        ]);

        $response->assertRedirect(route('familia.solicituds.index'));

        $this->assertDatabaseHas('solicitud', [
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
        ]);

        $this->assertDatabaseMissing('solicitud', [
            'fam_id' => $otraFamilia->user_id,
        ]);
    }

    public function test_una_familia_no_puede_acceder_a_las_rutas_de_admin(): void
    {
        $familia = $this->familia();
        $servei = $this->servei();

        $solicitud = Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'pendent',
        ]);

        $actingAsFamilia = $this->actingAs($familia->usuari, 'usuari');

        $actingAsFamilia->get(route('admin.solicituds.index'))->assertRedirect(route('login'));

        $this->actingAs($familia->usuari, 'usuari')
            ->patch(route('admin.solicituds.update', $solicitud), ['estat' => 'tramitada'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('solicitud', [
            'sol_id' => $solicitud->sol_id,
            'estat' => 'pendent',
        ]);
    }

    public function test_las_solicitudes_de_la_familia_se_ordenan_por_fecha_descendente(): void
    {
        $familia = $this->familia();
        $servei = $this->servei();

        $antigua = Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'tancada',
            'observacions' => 'Solicitud antigua',
        ]);
        $antigua->forceFill(['created_at' => now()->subDays(10)])->save();

        $reciente = Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'pendent',
            'observacions' => 'Solicitud reciente',
        ]);
        $reciente->forceFill(['created_at' => now()])->save();

        $response = $this->actingAs($familia->usuari, 'usuari')->get(route('familia.solicituds.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['Solicitud reciente', 'Solicitud antigua']);
    }

    public function test_el_admin_ve_las_solicitudes_ordenadas_por_fecha_descendente(): void
    {
        $familia = $this->familia();
        $servei = $this->servei();

        $antigua = Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'tancada',
            'observacions' => 'Solicitud antigua',
        ]);
        $antigua->forceFill(['created_at' => now()->subDays(10)])->save();

        $reciente = Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'pendent',
            'observacions' => 'Solicitud reciente',
        ]);
        $reciente->forceFill(['created_at' => now()])->save();

        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.solicituds.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['Solicitud reciente', 'Solicitud antigua']);
    }

    public function test_el_admin_ve_el_listado_de_todas_las_solicitudes(): void
    {
        $familia = $this->familia();
        $otraFamilia = $this->familia('Altra Família', 'altra@lald.local');
        $servei = $this->servei();

        Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'pendent',
            'observacions' => 'Solicitud de la primera familia',
        ]);

        Solicitud::create([
            'fam_id' => $otraFamilia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'tancada',
            'observacions' => 'Solicitud de la segunda familia',
        ]);

        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.solicituds.index'));

        $response->assertOk();
        $response->assertSee('Solicitud de la primera familia');
        $response->assertSee('Solicitud de la segunda familia');
        $response->assertSee($familia->usuari->nom);
        $response->assertSee($otraFamilia->usuari->nom);
    }

    public function test_el_admin_puede_cambiar_el_estado_de_una_solicitud(): void
    {
        $familia = $this->familia();
        $servei = $this->servei();

        $solicitud = Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'pendent',
        ]);

        $response = $this->actingAs($this->admin(), 'admin')
            ->patch(route('admin.solicituds.update', $solicitud), ['estat' => 'tramitada']);

        $response->assertRedirect(route('admin.solicituds.index'));

        $this->assertDatabaseHas('solicitud', [
            'sol_id' => $solicitud->sol_id,
            'estat' => 'tramitada',
        ]);
    }

    public function test_el_admin_no_puede_poner_un_estado_fuera_del_enum(): void
    {
        $familia = $this->familia();
        $servei = $this->servei();

        $solicitud = Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $servei->servei_id,
            'estat' => 'pendent',
        ]);

        $response = $this->actingAs($this->admin(), 'admin')
            ->patch(route('admin.solicituds.update', $solicitud), ['estat' => 'inventat']);

        $response->assertSessionHasErrors('estat');

        $this->assertDatabaseHas('solicitud', [
            'sol_id' => $solicitud->sol_id,
            'estat' => 'pendent',
        ]);
    }
}
