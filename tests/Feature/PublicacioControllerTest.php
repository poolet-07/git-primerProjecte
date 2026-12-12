<?php

namespace Tests\Feature;

use App\Mail\PublicacionsCompartides;
use App\Models\Administrador;
use App\Models\Familia;
use App\Models\Metge;
use App\Models\Publicacio;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicacioControllerTest extends TestCase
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

    private function metge(string $nom = 'Dr. Prova', string $correu = 'metge@lald.local'): Metge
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
            'comite_experts' => false,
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

    private function publicacio(array $overrides = []): Publicacio
    {
        return Publicacio::create(array_merge([
            'any' => 2024,
            'autor' => 'Dra. Autora',
            'titol' => 'Un estudi interessant',
            'url' => 'https://example.com/estudi',
            'revista' => 'Revista de Prova',
        ], $overrides));
    }

    public function test_admin_puede_crear_una_publicacion(): void
    {
        $response = $this->actingAs($this->admin(), 'admin')->post(route('admin.publicacions.store'), [
            'any' => 2023,
            'autor' => 'Dr. Investigador',
            'titol' => 'Nou estudi',
            'url' => 'https://example.com/nou-estudi',
            'revista' => 'The Lancet',
        ]);

        $response->assertRedirect(route('admin.publicacions.index'));

        $this->assertDatabaseHas('publicacions', [
            'titol' => 'Nou estudi',
            'any' => 2023,
            'revista' => 'The Lancet',
        ]);
    }

    public function test_crear_una_publicacion_valida_el_anyo_y_la_url(): void
    {
        $response = $this->actingAs($this->admin(), 'admin')->post(route('admin.publicacions.store'), [
            'any' => 1800,
            'autor' => 'Dr. Investigador',
            'titol' => 'Nou estudi',
            'url' => 'no-es-una-url',
            'revista' => 'The Lancet',
        ]);

        $response->assertSessionHasErrors(['any', 'url']);
        $this->assertDatabaseMissing('publicacions', ['titol' => 'Nou estudi']);
    }

    public function test_admin_puede_editar_una_publicacion(): void
    {
        $publicacio = $this->publicacio();

        $response = $this->actingAs($this->admin(), 'admin')->put(route('admin.publicacions.update', $publicacio), [
            'any' => 2025,
            'autor' => $publicacio->autor,
            'titol' => 'Títol actualitzat',
            'url' => $publicacio->url,
            'revista' => $publicacio->revista,
        ]);

        $response->assertRedirect(route('admin.publicacions.index'));

        $publicacio->refresh();
        $this->assertSame('Títol actualitzat', $publicacio->titol);
        $this->assertSame(2025, $publicacio->any);
    }

    public function test_admin_puede_eliminar_una_publicacion(): void
    {
        $publicacio = $this->publicacio();

        $response = $this->actingAs($this->admin(), 'admin')->delete(route('admin.publicacions.destroy', $publicacio));

        $response->assertRedirect(route('admin.publicacions.index'));
        $this->assertDatabaseMissing('publicacions', ['pub_id' => $publicacio->pub_id]);
    }

    public function test_admin_puede_enviar_publicaciones_por_correo_a_los_medicos_elegidos(): void
    {
        Mail::fake();

        $publicacio1 = $this->publicacio(['titol' => 'Estudi U']);
        $publicacio2 = $this->publicacio(['titol' => 'Estudi Dos']);
        $metge1 = $this->metge('Dr. Un', 'un@lald.local');
        $metge2 = $this->metge('Dra. Dos', 'dos@lald.local');

        $response = $this->actingAs($this->admin(), 'admin')->post(route('admin.publicacions.enviar'), [
            'publicacions' => [$publicacio1->pub_id, $publicacio2->pub_id],
            'metges' => [$metge1->user_id, $metge2->user_id],
        ]);

        $response->assertRedirect(route('admin.publicacions.index'));

        Mail::assertSent(PublicacionsCompartides::class, 2);

        Mail::assertSent(PublicacionsCompartides::class, function (PublicacionsCompartides $mail) use ($metge1, $publicacio1, $publicacio2) {
            return $mail->hasTo($metge1->usuari->correu)
                && $mail->publicacions->pluck('titol')->contains($publicacio1->titol)
                && $mail->publicacions->pluck('titol')->contains($publicacio2->titol);
        });

        Mail::assertSent(PublicacionsCompartides::class, function (PublicacionsCompartides $mail) use ($metge2) {
            return $mail->hasTo($metge2->usuari->correu);
        });
    }

    public function test_enviar_publicaciones_sin_elegir_ningun_medico_falla_la_validacion(): void
    {
        Mail::fake();

        $publicacio = $this->publicacio();

        $response = $this->actingAs($this->admin(), 'admin')->post(route('admin.publicacions.enviar'), [
            'publicacions' => [$publicacio->pub_id],
            'metges' => [],
        ]);

        $response->assertSessionHasErrors('metges');
        Mail::assertNothingSent();
    }

    public function test_el_medico_ve_el_listado_de_publicaciones(): void
    {
        $this->publicacio(['titol' => 'Estudi Visible']);
        $metge = $this->metge();

        $response = $this->actingAs($metge->usuari, 'usuari')->get(route('metge.publicacions.index'));

        $response->assertOk();
        $response->assertSee('Estudi Visible');
    }

    public function test_una_familia_no_puede_acceder_al_listado_de_publicaciones_del_medico(): void
    {
        $familia = $this->familia();

        $response = $this->actingAs($familia->usuari, 'usuari')->get(route('metge.publicacions.index'));

        $response->assertForbidden();
    }

    public function test_una_familia_no_puede_acceder_a_las_rutas_de_admin_de_publicaciones(): void
    {
        $familia = $this->familia();
        $publicacio = $this->publicacio();

        $this->actingAs($familia->usuari, 'usuari')
            ->get(route('admin.publicacions.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($familia->usuari, 'usuari')
            ->delete(route('admin.publicacions.destroy', $publicacio))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('publicacions', ['pub_id' => $publicacio->pub_id]);
    }
}
