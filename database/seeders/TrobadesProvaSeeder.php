<?php

namespace Database\Seeders;

use App\Models\Foto;
use App\Models\Trobada;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class TrobadesProvaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trobades = [
            [
                'data' => '2026-03-14',
                'hora' => '11:00',
                'ciutat' => 'Barcelona',
                'descripcio' => 'Encuentro de familias en Barcelona.',
                'fotos' => ['2.jpg', '3-1024x819.png'],
            ],
            [
                'data' => '2026-06-20',
                'hora' => '10:30',
                'ciutat' => 'Girona',
                'descripcio' => 'Encuentro de familias en Girona.',
                'fotos' => ['COMITE-DE-EXPERTOS-LAL-D-1024x768.png'],
            ],
            [
                'data' => '2026-10-10',
                'hora' => '12:00',
                'ciutat' => 'Tarragona',
                'descripcio' => 'Encuentro de familias en Tarragona.',
                'fotos' => [
                    'IV-Encuentro_Familias_LALD_2022_GRUPO-scaled.jpg',
                    'VIII-ENCUENTRO-DE-FAMILIAS-LAL-D-1-980x653.png',
                ],
            ],
            [
                'data' => '2027-04-17',
                'hora' => '11:30',
                'ciutat' => 'Lleida',
                'descripcio' => 'Encuentro de familias en Lleida.',
                'fotos' => ['2.jpg'],
            ],
        ];

        foreach ($trobades as $dades) {
            $existent = Trobada::where('ciutat', $dades['ciutat'])
                ->whereDate('data', $dades['data'])
                ->exists();

            if ($existent) {
                continue;
            }

            $trobada = Trobada::create([
                'data' => $dades['data'],
                'hora' => $dades['hora'],
                'ciutat' => $dades['ciutat'],
                'descripcio' => $dades['descripcio'],
                'pdf_info' => '',
            ]);

            $trobada->update(['pdf_info' => $this->guardarPdfInfo($trobada)]);

            foreach ($dades['fotos'] as $nomFitxer) {
                Foto::create([
                    'trob_id' => $trobada->trob_id,
                    'ruta' => $this->guardarFoto($trobada, $nomFitxer),
                ]);
            }
        }
    }

    private function guardarPdfInfo(Trobada $trobada): string
    {
        $pdf = <<<'PDF'
            %PDF-1.4
            1 0 obj
            << /Type /Catalog /Pages 2 0 R >>
            endobj
            2 0 obj
            << /Type /Pages /Kids [3 0 R] /Count 1 >>
            endobj
            3 0 obj
            << /Type /Page /Parent 2 0 R /MediaBox [0 0 200 200] /Resources << >> /Contents 4 0 R >>
            endobj
            4 0 obj
            << /Length 44 >>
            stream
            BT /F1 18 Tf 20 100 Td (Trobada de prova) Tj ET
            endstream
            endobj
            trailer
            << /Root 1 0 R >>
            %%EOF
            PDF;

        $ruta = "trobades/{$trobada->trob_id}/info.pdf";

        Storage::disk('local')->put($ruta, $pdf);

        return $ruta;
    }

    private function guardarFoto(Trobada $trobada, string $nomFitxer): string
    {
        $origen = database_path("seeders/imatges/trobades/{$nomFitxer}");
        $ruta = "fotos/{$trobada->trob_id}/{$nomFitxer}";

        Storage::disk('local')->put($ruta, file_get_contents($origen));

        return $ruta;
    }
}
