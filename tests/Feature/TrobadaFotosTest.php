<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\Foto;
use App\Models\Trobada;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrobadaFotosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    private function admin(): Administrador
    {
        return Administrador::create([
            'user' => 'admin',
            'correu' => 'admin@lald.local',
            'pwd' => Hash::make('secret123'),
        ]);
    }

    private function familia(): Usuari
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

    private function trobada(): Trobada
    {
        return Trobada::create([
            'data' => '2026-06-01',
            'hora' => '10:30',
            'ciutat' => 'Barcelona',
            'descripcio' => 'Trobada de prova',
            'pdf_info' => 'trobades/1/info.pdf',
        ]);
    }

    public function test_admin_crea_una_trobada_con_pdf(): void
    {
        $response = $this->actingAs($this->admin(), 'admin')->post(route('admin.trobades.store'), [
            'data' => '2026-06-01',
            'hora' => '10:30',
            'ciutat' => 'Barcelona',
            'descripcio' => 'Trobada de prova',
            'pdf_info' => UploadedFile::fake()->create('info.pdf', 100, 'application/pdf'),
        ]);

        $trobada = Trobada::first();

        $this->assertNotNull($trobada);
        $response->assertRedirect(route('admin.trobades.show', $trobada));
        Storage::disk('local')->assertExists($trobada->pdf_info);
    }

    public function test_admin_sube_una_foto_a_la_trobada(): void
    {
        $trobada = $this->trobada();
        Storage::disk('local')->put($trobada->pdf_info, 'contenido');

        $this->actingAs($this->admin(), 'admin')->post(route('admin.trobades.fotos.store', $trobada), [
            'fitxer' => UploadedFile::fake()->image('foto.jpg'),
        ]);

        $foto = Foto::where('trob_id', $trobada->trob_id)->first();

        $this->assertNotNull($foto);
        Storage::disk('local')->assertExists($foto->ruta);
    }

    public function test_actualizar_el_pdf_borra_el_anterior(): void
    {
        $trobada = $this->trobada();
        Storage::disk('local')->put($trobada->pdf_info, 'contenido antiguo');
        $pdfAntiguo = $trobada->pdf_info;

        $this->actingAs($this->admin(), 'admin')->put(route('admin.trobades.update', $trobada), [
            'data' => '2026-06-01',
            'hora' => '10:30',
            'ciutat' => 'Barcelona',
            'descripcio' => 'Trobada de prova',
            'pdf_info' => UploadedFile::fake()->create('nuevo.pdf', 100, 'application/pdf'),
        ]);

        $trobada->refresh();

        Storage::disk('local')->assertMissing($pdfAntiguo);
        Storage::disk('local')->assertExists($trobada->pdf_info);
        $this->assertNotSame($pdfAntiguo, $trobada->pdf_info);
    }

    public function test_no_subir_pdf_nuevo_mantiene_el_existente(): void
    {
        $trobada = $this->trobada();
        Storage::disk('local')->put($trobada->pdf_info, 'contenido');
        $pdfOriginal = $trobada->pdf_info;

        $this->actingAs($this->admin(), 'admin')->put(route('admin.trobades.update', $trobada), [
            'data' => '2026-06-01',
            'hora' => '10:30',
            'ciutat' => 'Girona',
            'descripcio' => 'Trobada de prova',
        ]);

        $trobada->refresh();

        $this->assertSame($pdfOriginal, $trobada->pdf_info);
        $this->assertSame('Girona', $trobada->ciutat);
        Storage::disk('local')->assertExists($pdfOriginal);
    }

    public function test_borrar_una_trobada_borra_del_disco_el_pdf_y_sus_fotos(): void
    {
        $trobada = $this->trobada();
        Storage::disk('local')->put($trobada->pdf_info, 'contenido');

        $foto = Foto::create([
            'trob_id' => $trobada->trob_id,
            'ruta' => "fotos/{$trobada->trob_id}/foto.jpg",
        ]);
        Storage::disk('local')->put($foto->ruta, 'contenido');

        $this->actingAs($this->admin(), 'admin')->delete(route('admin.trobades.destroy', $trobada));

        Storage::disk('local')->assertMissing($trobada->pdf_info);
        Storage::disk('local')->assertMissing($foto->ruta);
        $this->assertDatabaseMissing('trobades', ['trob_id' => $trobada->trob_id]);
        $this->assertDatabaseMissing('fotos', ['foto_id' => $foto->foto_id]);
    }

    public function test_borrar_una_foto_individual_la_quita_del_disco(): void
    {
        $trobada = $this->trobada();
        Storage::disk('local')->put($trobada->pdf_info, 'contenido');

        $foto = Foto::create([
            'trob_id' => $trobada->trob_id,
            'ruta' => "fotos/{$trobada->trob_id}/foto.jpg",
        ]);
        Storage::disk('local')->put($foto->ruta, 'contenido');

        $this->actingAs($this->admin(), 'admin')->delete(route('admin.fotos.destroy', $foto));

        Storage::disk('local')->assertMissing($foto->ruta);
        $this->assertDatabaseMissing('fotos', ['foto_id' => $foto->foto_id]);
        $this->assertDatabaseHas('trobades', ['trob_id' => $trobada->trob_id]);
    }

    public function test_invitado_no_puede_gestionar_trobades(): void
    {
        $response = $this->get(route('admin.trobades.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_puede_descargar_el_pdf_y_la_foto(): void
    {
        $trobada = $this->trobada();
        Storage::disk('local')->put($trobada->pdf_info, 'contenido');

        $foto = Foto::create([
            'trob_id' => $trobada->trob_id,
            'ruta' => "fotos/{$trobada->trob_id}/foto.jpg",
        ]);
        Storage::disk('local')->put($foto->ruta, 'contenido');

        $admin = $this->admin();

        $this->actingAs($admin, 'admin')
            ->get(route('trobades.pdf.download', $trobada))
            ->assertOk();

        $this->actingAs($admin, 'admin')
            ->get(route('fotos.download', $foto))
            ->assertOk();
    }

    public function test_cualquier_usuari_puede_descargar_el_pdf_y_la_foto(): void
    {
        $trobada = $this->trobada();
        Storage::disk('local')->put($trobada->pdf_info, 'contenido');

        $foto = Foto::create([
            'trob_id' => $trobada->trob_id,
            'ruta' => "fotos/{$trobada->trob_id}/foto.jpg",
        ]);
        Storage::disk('local')->put($foto->ruta, 'contenido');

        $familia = $this->familia();

        $this->actingAs($familia, 'usuari')
            ->get(route('trobades.pdf.download', $trobada))
            ->assertOk();

        $this->actingAs($familia, 'usuari')
            ->get(route('fotos.download', $foto))
            ->assertOk();
    }

    public function test_invitado_no_puede_descargar_el_pdf_ni_la_foto(): void
    {
        $trobada = $this->trobada();
        Storage::disk('local')->put($trobada->pdf_info, 'contenido');

        $foto = Foto::create([
            'trob_id' => $trobada->trob_id,
            'ruta' => "fotos/{$trobada->trob_id}/foto.jpg",
        ]);
        Storage::disk('local')->put($foto->ruta, 'contenido');

        $this->get(route('trobades.pdf.download', $trobada))->assertRedirect(route('login'));
        $this->get(route('fotos.download', $foto))->assertRedirect(route('login'));
    }
}
