<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Usuari;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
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

    private function usuari(): Usuari
    {
        return Usuari::create([
            'nom' => 'Família Prova',
            'correu' => 'familia@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000001',
            'rol' => 'familia',
            'actiu' => true,
        ]);
    }

    private function capturarToken(object $notifiable): string
    {
        $token = null;

        Notification::assertSentTo($notifiable, ResetPassword::class, function ($notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        return $token;
    }

    public function test_admin_puede_pedir_enlace_de_recuperacion(): void
    {
        Notification::fake();
        $admin = $this->admin();

        $response = $this->post(route('password.email'), ['correu' => 'admin@lald.local']);

        $response->assertSessionHas('status');
        Notification::assertSentTo($admin, ResetPassword::class);
    }

    public function test_usuari_puede_pedir_enlace_de_recuperacion(): void
    {
        Notification::fake();
        $usuari = $this->usuari();

        $response = $this->post(route('password.email'), ['correu' => 'familia@lald.local']);

        $response->assertSessionHas('status');
        Notification::assertSentTo($usuari, ResetPassword::class);
    }

    public function test_correo_inexistente_muestra_error(): void
    {
        Notification::fake();

        $response = $this->post(route('password.email'), ['correu' => 'nadie@lald.local']);

        $response->assertSessionHasErrors('correu');
        Notification::assertNothingSent();
    }

    public function test_admin_puede_restablecer_su_contrasena(): void
    {
        Notification::fake();
        $admin = $this->admin();

        $this->post(route('password.email'), ['correu' => 'admin@lald.local']);
        $token = $this->capturarToken($admin);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'correu' => 'admin@lald.local',
            'pwd' => 'nuevacontrasena',
            'pwd_confirmation' => 'nuevacontrasena',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('nuevacontrasena', $admin->refresh()->pwd));
    }

    public function test_usuari_puede_restablecer_su_contrasena(): void
    {
        Notification::fake();
        $usuari = $this->usuari();

        $this->post(route('password.email'), ['correu' => 'familia@lald.local']);
        $token = $this->capturarToken($usuari);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'correu' => 'familia@lald.local',
            'pwd' => 'nuevacontrasena',
            'pwd_confirmation' => 'nuevacontrasena',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('nuevacontrasena', $usuari->refresh()->pwd));
    }

    public function test_token_invalido_no_permite_restablecer(): void
    {
        $admin = $this->admin();
        $pwdOriginal = $admin->pwd;

        $response = $this->post(route('password.update'), [
            'token' => 'token-invalido',
            'correu' => 'admin@lald.local',
            'pwd' => 'nuevacontrasena',
            'pwd_confirmation' => 'nuevacontrasena',
        ]);

        $response->assertSessionHasErrors('correu');
        $this->assertSame($pwdOriginal, $admin->refresh()->pwd);
    }
}
