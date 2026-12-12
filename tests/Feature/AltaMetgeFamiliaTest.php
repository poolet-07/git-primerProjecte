<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Familia;
use App\Models\Metge;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AltaMetgeFamiliaTest extends TestCase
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

    public function test_admin_puede_crear_un_metge_del_comite(): void
    {
        $response = $this->actingAs($this->admin(), 'admin')->post('/admin/metges', [
            'nom' => 'Dra. Prova',
            'correu' => 'metge@lald.local',
            'pwd' => 'secret123',
            'telefon' => '600000000',
            'hospital' => 'Hospital Clínic',
            'comite_experts' => '1',
        ]);

        $response->assertRedirect(route('admin.metges.index'));

        $usuari = Usuari::where('correu', 'metge@lald.local')->first();
        $this->assertNotNull($usuari);
        $this->assertSame('metge', $usuari->rol);
        $this->assertTrue($usuari->actiu);

        $metge = Metge::find($usuari->id);
        $this->assertNotNull($metge);
        $this->assertSame('Hospital Clínic', $metge->hospital);
        $this->assertTrue($metge->comite_experts);
    }

    public function test_metge_sin_marcar_comite_queda_en_false(): void
    {
        $this->actingAs($this->admin(), 'admin')->post('/admin/metges', [
            'nom' => 'Dr. Prova',
            'correu' => 'metge2@lald.local',
            'pwd' => 'secret123',
            'telefon' => '600000000',
            'hospital' => 'Hospital de Sant Pau',
        ]);

        $usuari = Usuari::where('correu', 'metge2@lald.local')->first();
        $this->assertFalse($usuari->metge->comite_experts);
    }

    public function test_admin_puede_crear_una_familia(): void
    {
        $response = $this->actingAs($this->admin(), 'admin')->post('/admin/families', [
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'pwd' => 'secret123',
            'telefon' => '600000001',
            'poblacio' => 'Barcelona',
        ]);

        $response->assertRedirect(route('admin.families.index'));

        $usuari = Usuari::where('correu', 'familia@lald.local')->first();
        $this->assertNotNull($usuari);
        $this->assertSame('familia', $usuari->rol);

        $familia = Familia::find($usuari->id);
        $this->assertNotNull($familia);
        $this->assertSame('Barcelona', $familia->poblacio);
        $this->assertFalse($familia->consent_fotos);
        $this->assertNull($familia->consent_fotos_at);
    }

    public function test_correu_duplicado_no_crea_fila_huerfana_en_usuaris(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')->post('/admin/metges', [
            'nom' => 'Dr. Un',
            'correu' => 'duplicado@lald.local',
            'pwd' => 'secret123',
            'telefon' => '600000000',
            'hospital' => 'Hospital Un',
        ]);

        $response = $this->actingAs($admin, 'admin')->post('/admin/metges', [
            'nom' => 'Dr. Dos',
            'correu' => 'duplicado@lald.local',
            'pwd' => 'secret123',
            'telefon' => '600000001',
            'hospital' => 'Hospital Dos',
        ]);

        $response->assertSessionHasErrors('correu');
        $this->assertSame(1, Usuari::where('correu', 'duplicado@lald.local')->count());
        $this->assertSame(1, Metge::count());
    }

    public function test_un_usuari_no_admin_no_puede_crear_metges(): void
    {
        $metge = Usuari::create([
            'nom' => 'Dr. Prova',
            'correu' => 'metge@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000000',
            'rol' => 'metge',
            'actiu' => true,
        ]);

        $response = $this->actingAs($metge, 'usuari')->post('/admin/metges', [
            'nom' => 'Intento',
            'correu' => 'otro@lald.local',
            'pwd' => 'secret123',
            'telefon' => '600000000',
            'hospital' => 'Hospital',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertSame(0, Usuari::where('correu', 'otro@lald.local')->count());
    }

    public function test_invitado_no_puede_crear_familias(): void
    {
        $response = $this->post('/admin/families', [
            'nom' => 'Intento',
            'correu' => 'intento@lald.local',
            'pwd' => 'secret123',
            'telefon' => '600000000',
            'poblacio' => 'Barcelona',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertSame(0, Usuari::where('correu', 'intento@lald.local')->count());
    }
}
