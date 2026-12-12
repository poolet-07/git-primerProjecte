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

    public function test_admin_ve_el_listado_de_pacientes(): void
    {
        $admin = Administrador::create([
            'user' => 'admin',
            'correu' => 'admin@lald.local',
            'pwd' => Hash::make('secret123'),
        ]);

        $usuari = Usuari::create([
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000001',
            'rol' => 'familia',
            'actiu' => true,
        ]);

        Familia::create([
            'user_id' => $usuari->id,
            'poblacio' => 'Barcelona',
        ]);

        Pacient::create([
            'fam_id' => $usuari->id,
            'nom' => 'Pacient de Prova',
            'data_naix' => '2015-06-10',
        ]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.pacients.index'));

        $response->assertOk();
        $response->assertSee('Pacient de Prova');
    }
}
