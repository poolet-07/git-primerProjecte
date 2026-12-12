<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrador_puede_iniciar_sesion_con_correu_y_pwd(): void
    {
        $admin = Administrador::create([
            'user' => 'admin',
            'correu' => 'admin@lald.local',
            'pwd' => Hash::make('secret123'),
        ]);

        $response = $this->post('/login', [
            'correu' => 'admin@lald.local',
            'pwd' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.menu'));
        $this->assertTrue(Auth::guard('admin')->check());
        $this->assertSame($admin->id, Auth::guard('admin')->id());
    }

    public function test_administrador_con_contrasena_incorrecta_no_entra(): void
    {
        Administrador::create([
            'user' => 'admin',
            'correu' => 'admin@lald.local',
            'pwd' => Hash::make('secret123'),
        ]);

        $response = $this->post('/login', [
            'correu' => 'admin@lald.local',
            'pwd' => 'incorrecta',
        ]);

        $response->assertSessionHasErrors('correu');
        $this->assertFalse(Auth::guard('admin')->check());
    }

    public function test_metge_activo_inicia_sesion_y_va_a_metge_menu(): void
    {
        Usuari::create([
            'nom' => 'Dr. Prova',
            'correu' => 'metge@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000000',
            'rol' => 'metge',
            'actiu' => true,
        ]);

        $response = $this->post('/login', [
            'correu' => 'metge@lald.local',
            'pwd' => 'secret123',
        ]);

        $response->assertRedirect(route('metge.menu'));
        $this->assertTrue(Auth::guard('usuari')->check());
    }

    public function test_familia_activa_inicia_sesion_y_va_a_familia_menu(): void
    {
        Usuari::create([
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000001',
            'rol' => 'familia',
            'actiu' => true,
        ]);

        $response = $this->post('/login', [
            'correu' => 'familia@lald.local',
            'pwd' => 'secret123',
        ]);

        $response->assertRedirect(route('familia.menu'));
    }

    public function test_usuari_desactivado_con_credenciales_correctas_ve_mensaje_especifico(): void
    {
        Usuari::create([
            'nom' => 'Família Inactiva',
            'correu' => 'inactiva@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000002',
            'rol' => 'familia',
            'actiu' => false,
        ]);

        $response = $this->post('/login', [
            'correu' => 'inactiva@lald.local',
            'pwd' => 'secret123',
        ]);

        $response->assertSessionHasErrors([
            'correu' => "El teu compte està desactivat. Contacta amb l'associació.",
        ]);
        $this->assertFalse(Auth::guard('usuari')->check());
    }

    public function test_metge_no_puede_acceder_al_area_de_familia(): void
    {
        $metge = Usuari::create([
            'nom' => 'Dr. Prova',
            'correu' => 'metge@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000000',
            'rol' => 'metge',
            'actiu' => true,
        ]);

        $response = $this->actingAs($metge, 'usuari')->get('/familia');

        $response->assertForbidden();
    }

    public function test_familia_no_puede_acceder_al_area_de_metge(): void
    {
        $familia = Usuari::create([
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000001',
            'rol' => 'familia',
            'actiu' => true,
        ]);

        $response = $this->actingAs($familia, 'usuari')->get('/metge');

        $response->assertForbidden();
    }

    public function test_logout_cierra_la_sesion(): void
    {
        $admin = Administrador::create([
            'user' => 'admin',
            'correu' => 'admin@lald.local',
            'pwd' => Hash::make('secret123'),
        ]);

        $this->actingAs($admin, 'admin');
        $this->assertTrue(Auth::guard('admin')->check());

        $response = $this->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertFalse(Auth::guard('admin')->check());
    }
}
