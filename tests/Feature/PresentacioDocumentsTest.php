<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Models\DocumentPre;
use App\Models\FotoPre;
use App\Models\Metge;
use App\Models\Presentacio;
use App\Models\Usuari;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PresentacioDocumentsTest extends TestCase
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

    private function metge(bool $comiteExperts): Usuari
    {
        $usuari = Usuari::create([
            'nom' => 'Dr. Prova',
            'correu' => 'metge@lald.local',
            'pwd' => Hash::make('secret123'),
            'telefon' => '600000000',
            'rol' => 'metge',
            'actiu' => true,
        ]);

        Metge::create([
            'user_id' => $usuari->id,
            'hospital' => 'Hospital Prova',
            'comite_experts' => $comiteExperts,
        ]);

        return $usuari;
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

    private function presentacio(): Presentacio
    {
        return Presentacio::create([
            'titol' => 'Sessió de prova',
            'ponent' => 'Dr. Ponent',
            'data' => '2026-06-01',
        ]);
    }

    public function test_admin_sube_un_documento_al_disco_privado(): void
    {
        $presentacio = $this->presentacio();

        $this->actingAs($this->admin(), 'admin')->post(route('admin.presentacions.documents.store', $presentacio), [
            'tipus' => 'acta',
            'fitxer' => UploadedFile::fake()->create('acta.pdf', 100, 'application/pdf'),
        ]);

        $document = DocumentPre::where('pre_id', $presentacio->pre_id)->first();

        $this->assertNotNull($document);
        $this->assertSame('acta', $document->tipus);
        $this->assertSame('acta.pdf', $document->nom_original);
        Storage::disk('local')->assertExists($document->ruta);
    }

    public function test_admin_sube_una_foto_al_disco_privado(): void
    {
        $presentacio = $this->presentacio();

        $this->actingAs($this->admin(), 'admin')->post(route('admin.presentacions.fotos.store', $presentacio), [
            'fitxer' => UploadedFile::fake()->image('foto.jpg'),
        ]);

        $foto = FotoPre::where('pre_id', $presentacio->pre_id)->first();

        $this->assertNotNull($foto);
        Storage::disk('local')->assertExists($foto->ruta);
    }

    public function test_admin_puede_descargar_el_documento(): void
    {
        $presentacio = $this->presentacio();
        $document = DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => 'acta',
            'ruta' => 'documents_pre/1/acta.pdf',
            'nom_original' => 'acta.pdf',
        ]);
        Storage::disk('local')->put($document->ruta, 'contenido');

        $response = $this->actingAs($this->admin(), 'admin')->get(route('documents-pre.download', $document));

        $response->assertOk();
    }

    public function test_metge_del_comite_puede_descargar_el_documento(): void
    {
        $presentacio = $this->presentacio();
        $document = DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => 'acta',
            'ruta' => 'documents_pre/1/acta.pdf',
            'nom_original' => 'acta.pdf',
        ]);
        Storage::disk('local')->put($document->ruta, 'contenido');

        $usuari = $this->metge(comiteExperts: true);

        $response = $this->actingAs($usuari, 'usuari')->get(route('documents-pre.download', $document));

        $response->assertOk();
    }

    public function test_metge_sin_comite_ve_el_mensaje_de_reservado(): void
    {
        $presentacio = $this->presentacio();
        $document = DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => 'acta',
            'ruta' => 'documents_pre/1/acta.pdf',
            'nom_original' => 'acta.pdf',
        ]);
        Storage::disk('local')->put($document->ruta, 'contenido');

        $usuari = $this->metge(comiteExperts: false);

        $response = $this->actingAs($usuari, 'usuari')->get(route('documents-pre.download', $document));

        $response->assertOk();
        $response->assertSee('reservada');
        $this->assertStringNotContainsString('contenido', $response->getContent());
    }

    public function test_metge_sin_comite_no_ve_el_contenido_de_las_presentaciones(): void
    {
        $presentacio = $this->presentacio();
        DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => 'acta',
            'ruta' => 'documents_pre/1/acta.pdf',
            'nom_original' => 'acta.pdf',
        ]);

        $usuari = $this->metge(comiteExperts: false);

        $response = $this->actingAs($usuari, 'usuari')->get(route('metge.presentacions.index'));

        $response->assertOk();
        $response->assertSee("reservada als membres del Comitè d'Experts", false);
        $response->assertDontSee($presentacio->titol);
        $response->assertDontSee($presentacio->ponent);
        $response->assertDontSee('acta.pdf');
    }

    public function test_metge_del_comite_ve_las_presentaciones_con_el_tipo_de_cada_documento(): void
    {
        $presentacio = $this->presentacio();
        DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => 'acta',
            'ruta' => 'documents_pre/1/acta.pdf',
            'nom_original' => 'acta.pdf',
        ]);

        $usuari = $this->metge(comiteExperts: true);

        $response = $this->actingAs($usuari, 'usuari')->get(route('metge.presentacions.index'));

        $response->assertOk();
        $response->assertSee($presentacio->titol);
        $response->assertSee($presentacio->ponent);
        $response->assertSee('acta.pdf');
        $response->assertSee('Acta');
    }

    public function test_familia_no_puede_acceder_a_los_documentos(): void
    {
        $presentacio = $this->presentacio();
        $document = DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => 'acta',
            'ruta' => 'documents_pre/1/acta.pdf',
            'nom_original' => 'acta.pdf',
        ]);
        Storage::disk('local')->put($document->ruta, 'contenido');

        $usuari = $this->familia();

        $response = $this->actingAs($usuari, 'usuari')->get(route('documents-pre.download', $document));

        $response->assertForbidden();
    }

    public function test_invitado_no_puede_acceder_a_los_documentos(): void
    {
        $presentacio = $this->presentacio();
        $document = DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => 'acta',
            'ruta' => 'documents_pre/1/acta.pdf',
            'nom_original' => 'acta.pdf',
        ]);
        Storage::disk('local')->put($document->ruta, 'contenido');

        $response = $this->get(route('documents-pre.download', $document));

        $response->assertRedirect(route('login'));
    }

    public function test_borrar_una_presentacion_borra_del_disco_sus_documentos_y_fotos(): void
    {
        $presentacio = $this->presentacio();

        $document = DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => 'acta',
            'ruta' => "documents_pre/{$presentacio->pre_id}/acta.pdf",
            'nom_original' => 'acta.pdf',
        ]);
        Storage::disk('local')->put($document->ruta, 'contenido');

        $foto = FotoPre::create([
            'pre_id' => $presentacio->pre_id,
            'ruta' => "fotos_pre/{$presentacio->pre_id}/foto.jpg",
        ]);
        Storage::disk('local')->put($foto->ruta, 'contenido');

        $this->actingAs($this->admin(), 'admin')->delete(route('admin.presentacions.destroy', $presentacio));

        Storage::disk('local')->assertMissing($document->ruta);
        Storage::disk('local')->assertMissing($foto->ruta);
        $this->assertDatabaseMissing('presentacions', ['pre_id' => $presentacio->pre_id]);
        $this->assertDatabaseMissing('documents_pre', ['doc_id' => $document->doc_id]);
        $this->assertDatabaseMissing('fotos_pre', ['foto_id' => $foto->foto_id]);
    }

    public function test_borrar_un_documento_individual_lo_quita_del_disco(): void
    {
        $presentacio = $this->presentacio();
        $document = DocumentPre::create([
            'pre_id' => $presentacio->pre_id,
            'tipus' => 'acta',
            'ruta' => "documents_pre/{$presentacio->pre_id}/acta.pdf",
            'nom_original' => 'acta.pdf',
        ]);
        Storage::disk('local')->put($document->ruta, 'contenido');

        $this->actingAs($this->admin(), 'admin')->delete(route('admin.documents-pre.destroy', $document));

        Storage::disk('local')->assertMissing($document->ruta);
        $this->assertDatabaseMissing('documents_pre', ['doc_id' => $document->doc_id]);
        $this->assertDatabaseHas('presentacions', ['pre_id' => $presentacio->pre_id]);
    }
}
