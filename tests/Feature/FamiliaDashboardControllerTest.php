<?php

namespace Tests\Feature;

use App\Models\Familia;
use App\Models\Servei;
use App\Models\Solicitud;
use App\Models\Trobada;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FamiliaDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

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

    public function test_el_inicio_de_familia_saluda_por_su_nombre_y_solo_muestra_sus_propios_datos(): void
    {
        $familia = $this->familia('Família Pròpia', 'propia@lald.local');
        $otraFamilia = $this->familia('Família Ajena', 'ajena@lald.local');
        $serveiPropio = $this->servei('Suport psicològic');
        $serveiAjeno = $this->servei('Suport social');

        Solicitud::create([
            'fam_id' => $familia->user_id,
            'servei_id' => $serveiPropio->servei_id,
            'estat' => 'pendent',
        ]);

        Solicitud::create([
            'fam_id' => $otraFamilia->user_id,
            'servei_id' => $serveiAjeno->servei_id,
            'estat' => 'tramitada',
        ]);

        $response = $this->actingAs($familia->usuari, 'usuari')->get(route('familia.menu'));

        $response->assertOk();
        $response->assertSee('Família Pròpia');
        $response->assertSee('Suport psicològic');
        $response->assertDontSee('Suport social');

        $datos = $response->original->getData();
        $this->assertSame(1, $datos['pendents']);
        $this->assertSame(0, $datos['tramitades']);
        $this->assertSame(0, $datos['tancades']);
    }

    public function test_el_inicio_de_familia_muestra_la_proxima_trobada_o_el_mensaje_de_que_no_hay(): void
    {
        $familia = $this->familia();

        $response = $this->actingAs($familia->usuari, 'usuari')->get(route('familia.menu'));

        $response->assertOk();
        $response->assertSee('No hay ninguna trobada programada.');

        $trobada = Trobada::create([
            'data' => '2999-01-01',
            'hora' => '11:00',
            'ciutat' => 'Girona',
            'descripcio' => 'Encuentro anual',
            'pdf_info' => 'x.pdf',
        ]);

        $response = $this->actingAs($familia->usuari, 'usuari')->get(route('familia.menu'));

        $response->assertOk();
        $response->assertSee('Girona');
        $response->assertSee('Encuentro anual');
    }
}
