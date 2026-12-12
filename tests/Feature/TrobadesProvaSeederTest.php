<?php

namespace Tests\Feature;

use App\Models\Foto;
use App\Models\Trobada;
use Database\Seeders\TrobadesProvaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrobadesProvaSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_seeder_crea_las_trobades_con_sus_fotos_y_pdf(): void
    {
        Storage::fake('local');

        (new TrobadesProvaSeeder)->run();

        $this->assertSame(4, Trobada::count());
        $this->assertSame(6, Foto::count());

        Trobada::all()->each(function (Trobada $trobada) {
            $this->assertNotSame('', $trobada->pdf_info);
            Storage::disk('local')->assertExists($trobada->pdf_info);

            $trobada->fotos->each(function (Foto $foto) {
                Storage::disk('local')->assertExists($foto->ruta);
            });
        });
    }

    public function test_el_seeder_incluye_una_trobada_futura(): void
    {
        Storage::fake('local');

        (new TrobadesProvaSeeder)->run();

        $this->assertTrue(Trobada::where('data', '>=', now())->exists());
    }

    public function test_el_seeder_es_idempotente(): void
    {
        Storage::fake('local');

        (new TrobadesProvaSeeder)->run();
        (new TrobadesProvaSeeder)->run();

        $this->assertSame(4, Trobada::count());
        $this->assertSame(6, Foto::count());
    }
}
