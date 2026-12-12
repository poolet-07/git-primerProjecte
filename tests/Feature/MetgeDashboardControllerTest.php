<?php

namespace Tests\Feature;

use App\Models\Metge;
use App\Models\Publicacio;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MetgeDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    private function metge(string $nom, string $correu, bool $comiteExperts): Metge
    {
        $usuari = Usuari::create([
            'nom' => $nom,
            'correu' => $correu,
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000002',
            'rol' => 'metge',
            'actiu' => true,
        ]);

        return Metge::create([
            'user_id' => $usuari->id,
            'hospital' => 'Hospital de Prova',
            'comite_experts' => $comiteExperts,
        ]);
    }

    public function test_el_inicio_de_medico_saluda_por_su_nombre_y_refleja_su_propio_comite(): void
    {
        $metgeDelComite = $this->metge('Dra. Comitè', 'comite@lald.local', comiteExperts: true);
        $metgeSenseComite = $this->metge('Dr. Sense', 'sense@lald.local', comiteExperts: false);

        $responseComite = $this->actingAs($metgeDelComite->usuari, 'usuari')->get(route('metge.menu'));
        $responseComite->assertOk();
        $responseComite->assertSee('Dra. Comitè');
        $responseComite->assertSee("Ets membre del Comitè d'Experts.", false);

        $responseSense = $this->actingAs($metgeSenseComite->usuari, 'usuari')->get(route('metge.menu'));
        $responseSense->assertOk();
        $responseSense->assertSee('Dr. Sense');
        $responseSense->assertDontSee("Ets membre del Comitè d'Experts.", false);
        $responseSense->assertSee("reservada als membres del Comitè d'Experts", false);
    }

    public function test_el_inicio_de_medico_muestra_las_cinco_publicaciones_mas_recientes(): void
    {
        foreach (range(2017, 2023) as $any) {
            Publicacio::create([
                'any' => $any,
                'autor' => 'Autor de prova',
                'titol' => "Publicació {$any}",
                'url' => 'https://example.com/'.$any,
                'revista' => 'Revista de Prova',
            ]);
        }

        $metge = $this->metge('Dr. Prova', 'prova@lald.local', comiteExperts: false);

        $response = $this->actingAs($metge->usuari, 'usuari')->get(route('metge.menu'));

        $response->assertOk();
        $response->assertSee('Publicació 2023');
        $response->assertSee('Publicació 2019');
        $response->assertDontSee('Publicació 2018');
        $response->assertDontSee('Publicació 2017');
    }
}
