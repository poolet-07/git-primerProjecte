<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Familia;
use App\Models\Pacient;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PacientControllerTest extends TestCase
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

    public function test_admin_ve_el_listado_de_pacientes(): void
    {
        $familia = $this->familia();

        Pacient::create([
            'fam_id' => $familia->user_id,
            'nom' => 'Pacient de Prova',
            'data_naix' => '2015-06-10',
        ]);

        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.pacients.index'));

        $response->assertOk();
        $response->assertSee('Pacient de Prova');
    }

    public function test_admin_puede_crear_un_paciente_eligiendo_familia(): void
    {
        $familia = $this->familia();

        $response = $this->actingAs($this->admin(), 'admin')->post(route('admin.pacients.store'), [
            'fam_id' => $familia->user_id,
            'nom' => 'Pacient Nou',
            'data_naix' => '2018-03-20',
        ]);

        $response->assertRedirect(route('admin.pacients.index'));

        $this->assertDatabaseHas('pacients', [
            'fam_id' => $familia->user_id,
            'nom' => 'Pacient Nou',
        ]);
    }

    public function test_crear_un_paciente_sin_familia_falla_la_validacion(): void
    {
        $response = $this->actingAs($this->admin(), 'admin')->post(route('admin.pacients.store'), [
            'fam_id' => '',
            'nom' => 'Pacient Nou',
            'data_naix' => '2018-03-20',
        ]);

        $response->assertSessionHasErrors('fam_id');
        $this->assertDatabaseMissing('pacients', ['nom' => 'Pacient Nou']);
    }

    public function test_admin_puede_editar_un_paciente_y_reasignar_familia(): void
    {
        $familiaOriginal = $this->familia();
        $familiaNueva = $this->familia('Altra Família', 'altra@lald.local');

        $pacient = Pacient::create([
            'fam_id' => $familiaOriginal->user_id,
            'nom' => 'Pacient de Prova',
            'data_naix' => '2015-06-10',
        ]);

        $response = $this->actingAs($this->admin(), 'admin')->put(route('admin.pacients.update', $pacient), [
            'fam_id' => $familiaNueva->user_id,
            'nom' => 'Pacient Actualitzat',
            'data_naix' => '2015-06-10',
        ]);

        $response->assertRedirect(route('admin.pacients.index'));

        $pacient->refresh();
        $this->assertSame($familiaNueva->user_id, $pacient->fam_id);
        $this->assertSame('Pacient Actualitzat', $pacient->nom);
    }

    public function test_admin_puede_eliminar_un_paciente(): void
    {
        $familia = $this->familia();

        $pacient = Pacient::create([
            'fam_id' => $familia->user_id,
            'nom' => 'Pacient de Prova',
            'data_naix' => '2015-06-10',
        ]);

        $response = $this->actingAs($this->admin(), 'admin')->delete(route('admin.pacients.destroy', $pacient));

        $response->assertRedirect(route('admin.pacients.index'));
        $this->assertDatabaseMissing('pacients', ['pac_id' => $pacient->pac_id]);
    }

    public function test_el_listado_escapa_correctamente_un_nombre_con_apostrofo(): void
    {
        $familia = $this->familia();

        Pacient::create([
            'fam_id' => $familia->user_id,
            'nom' => "Jordi d'Alòs",
            'data_naix' => '2015-06-10',
        ]);

        $response = $this->actingAs($this->admin(), 'admin')->get(route('admin.pacients.index'));

        $response->assertOk();
        $response->assertSee("Jordi d'Alòs");
        $response->assertSee("Jordi d\\u0027Al\u{00F2}s", false);
    }

    public function test_invitado_no_puede_gestionar_pacientes(): void
    {
        $response = $this->get(route('admin.pacients.index'));

        $response->assertRedirect(route('login'));
    }
}
