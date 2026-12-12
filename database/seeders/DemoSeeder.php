<?php

namespace Database\Seeders;

use App\Models\DocumentPre;
use App\Models\Familia;
use App\Models\Metge;
use App\Models\Pacient;
use App\Models\Presentacio;
use App\Models\Publicacio;
use App\Models\Servei;
use App\Models\Solicitud;
use App\Models\Usuari;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    private const SEED = 20261212;

    private const NUM_FAMILIES = 12;

    private const NUM_FAMILIES_INACTIVES = 2;

    private const NUM_METGES = 8;

    private const NUM_METGES_COMITE = 3;

    private const NUM_SOLICITUDS = 40;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Idempotente: si ya existe la primera familia de demostración, se
        // asume que el seeder se ejecutó antes y no se repite nada.
        if (Usuari::where('correu', 'demo.familia1@lald.local')->exists()) {
            return;
        }

        $faker = FakerFactory::create('es_ES');
        $faker->seed(self::SEED);

        $families = $this->crearFamilies($faker);
        $this->crearMetges($faker);
        $this->crearSolicituds($faker, $families);
        $this->crearPublicacions($faker);
        $this->crearPresentacions($faker);
    }

    /**
     * @return array<int, Familia>
     */
    private function crearFamilies(Generator $faker): array
    {
        $families = [];

        for ($i = 1; $i <= self::NUM_FAMILIES; $i++) {
            // Las dos últimas familias (11 y 12) son las inactivas.
            $esInactiva = $i > (self::NUM_FAMILIES - self::NUM_FAMILIES_INACTIVES);

            $families[] = DB::transaction(function () use ($faker, $i, $esInactiva) {
                $usuari = Usuari::create([
                    'nom' => 'Família '.$faker->lastName(),
                    'correu' => "demo.familia{$i}@lald.local",
                    'pwd' => Hash::make('demo1234'),
                    'telefon' => $faker->numerify('6########'),
                    'rol' => 'familia',
                    'actiu' => ! $esInactiva,
                ]);

                $familia = Familia::create([
                    'user_id' => $usuari->id,
                    'poblacio' => $faker->city(),
                    'consent_fotos' => $i % 2 === 0,
                    'consent_fotos_at' => $this->dataAleatoriaUltimsMesos($faker),
                    'consent_whatsapp' => $i % 3 !== 0,
                    'consent_whatsapp_at' => $this->dataAleatoriaUltimsMesos($faker),
                    'consent_dades' => $i % 4 !== 0,
                    'consent_dades_at' => $this->dataAleatoriaUltimsMesos($faker),
                ]);

                foreach (range(1, $faker->numberBetween(1, 2)) as $numeroPacient) {
                    Pacient::create([
                        'fam_id' => $familia->user_id,
                        'nom' => $faker->firstName(),
                        'data_naix' => $faker->dateTimeBetween('-17 years', '-2 years')->format('Y-m-d'),
                    ]);
                }

                return $familia;
            });
        }

        return $families;
    }

    private function crearMetges(Generator $faker): void
    {
        $hospitals = [
            'Hospital Clínic',
            'Hospital de Sant Pau',
            'Hospital La Fe',
            'Hospital Vall d\'Hebron',
            'Hospital 12 de Octubre',
            'Hospital Gregorio Marañón',
            'Hospital Ramón y Cajal',
            'Hospital Virgen del Rocío',
        ];

        for ($i = 1; $i <= self::NUM_METGES; $i++) {
            $comiteExperts = $i <= self::NUM_METGES_COMITE;
            $actiu = $i !== self::NUM_METGES;
            $titol = $faker->boolean() ? 'Dr.' : 'Dra.';

            DB::transaction(function () use ($faker, $hospitals, $i, $comiteExperts, $actiu, $titol) {
                $usuari = Usuari::create([
                    'nom' => "{$titol} {$faker->lastName()}",
                    'correu' => "demo.metge{$i}@lald.local",
                    'pwd' => Hash::make('demo1234'),
                    'telefon' => $faker->numerify('6########'),
                    'rol' => 'metge',
                    'actiu' => $actiu,
                ]);

                Metge::create([
                    'user_id' => $usuari->id,
                    'hospital' => $hospitals[$i - 1],
                    'comite_experts' => $comiteExperts,
                ]);
            });
        }
    }

    /**
     * @param  array<int, Familia>  $families
     */
    private function crearSolicituds(Generator $faker, array $families): void
    {
        $serveis = Servei::all();

        DB::transaction(function () use ($faker, $families, $serveis) {
            for ($i = 1; $i <= self::NUM_SOLICITUDS; $i++) {
                $mesosAtras = $faker->numberBetween(0, 7);

                Solicitud::create([
                    'fam_id' => $faker->randomElement($families)->user_id,
                    'servei_id' => $faker->randomElement($serveis)->servei_id,
                    'estat' => $faker->randomElement($this->estatsPonderats($mesosAtras)),
                    'observacions' => $faker->boolean(70) ? $faker->randomElement($this->comentarisSolicitud()) : null,
                ])->forceFill([
                    'created_at' => $this->dataDinsDelMes($faker, $mesosAtras),
                ])->save();
            }
        });
    }

    /**
     * Pondera el estado según la antigüedad: las solicitudes recientes son
     * mayoritariamente pendientes, las antiguas mayoritariamente cerradas.
     *
     * @return array<int, string>
     */
    private function estatsPonderats(int $mesosAtras): array
    {
        if ($mesosAtras <= 2) {
            $pesos = ['pendent' => 7, 'tramitada' => 2, 'tancada' => 1];
        } elseif ($mesosAtras <= 4) {
            $pesos = ['pendent' => 3, 'tramitada' => 4, 'tancada' => 3];
        } else {
            $pesos = ['pendent' => 1, 'tramitada' => 2, 'tancada' => 7];
        }

        $pool = [];

        foreach ($pesos as $estat => $pes) {
            $pool = array_merge($pool, array_fill(0, $pes, $estat));
        }

        return $pool;
    }

    private function crearPublicacions(Generator $faker): void
    {
        $publicacions = [
            2019 => ['revista' => 'The Lancet', 'titol' => 'Caracterización clínica de la deficiencia de lipasa ácida lisosomal en población pediátrica'],
            2020 => ['revista' => 'JAMA', 'titol' => 'Cribado neonatal para la detección precoz de la enfermedad de Wolman'],
            2021 => ['revista' => 'New England Journal of Medicine', 'titol' => 'Avances en el tratamiento enzimático sustitutivo de la LAL-D'],
            2022 => ['revista' => 'Nature Medicine', 'titol' => 'Manifestaciones hepáticas en pacientes con deficiencia de lipasa ácida lisosomal: serie de casos'],
            2023 => ['revista' => 'BMJ', 'titol' => 'Biomarcadores lipídicos para el diagnóstico diferencial de enfermedades metabólicas raras'],
            2024 => ['revista' => 'Pediatrics', 'titol' => 'Seguimiento a cinco años de pacientes pediátricos con LAL-D tratados con sebelipasa alfa'],
            2025 => ['revista' => 'European Journal of Human Genetics', 'titol' => 'Impacto de la terapia enzimática sustitutiva en la progresión de la fibrosis hepática'],
            2026 => ['revista' => 'Orphanet Journal of Rare Diseases', 'titol' => 'Revisión sistemática de las enfermedades raras del metabolismo lipídico en España'],
        ];

        DB::transaction(function () use ($faker, $publicacions) {
            foreach ($publicacions as $any => $dades) {
                Publicacio::create([
                    'any' => $any,
                    'autor' => $faker->name(),
                    'titol' => $dades['titol'],
                    'url' => 'https://example.com/publicacions/'.$any.'-'.Str::slug($dades['titol']),
                    'revista' => $dades['revista'],
                ]);
            }
        });
    }

    /**
     * @return array<int, string>
     */
    private function comentarisSolicitud(): array
    {
        return [
            'Querríamos información sobre ayudas para los desplazamientos a las revisiones médicas.',
            'Necesitamos apoyo psicológico para toda la familia, la situación nos está superando un poco.',
            '¿Podrían orientarnos sobre la dieta recomendada para nuestro hijo?',
            'Nos gustaría hablar con un profesional sobre cómo explicarle la enfermedad a su hermano pequeño.',
            'Solicitamos una cita con el Comité de Expertos lo antes posible, por favor.',
            'Agradeceríamos información sobre asociaciones de apoyo en nuestra zona.',
            'Estamos preocupados por los últimos resultados analíticos, ¿podrían revisarlos?',
            'Nos gustaría asistir a la próxima trobada pero necesitamos más información sobre horarios.',
            '¿Hay alguna ayuda económica disponible para el tratamiento?',
            'Querríamos una segunda opinión médica sobre el tratamiento actual.',
            'Nuestra hija empieza el colegio este curso y nos preocupa cómo gestionar su alimentación allí.',
            'Nos gustaría recibir apoyo para tramitar el certificado de discapacidad.',
            'Llevamos meses esperando cita con el especialista, ¿pueden ayudarnos a agilizarlo?',
            'Gracias por la atención recibida hasta ahora, solo queríamos haceros una consulta rápida.',
        ];
    }

    private function crearPresentacions(Generator $faker): void
    {
        $presentacions = [
            ['titol' => 'Avances en el diagnóstico precoz', 'ponent' => 'Dra. '.$faker->lastName(), 'data' => '2026-02-10'],
            ['titol' => 'Actualización de protocolos clínicos', 'ponent' => 'Dr. '.$faker->lastName(), 'data' => '2026-05-22'],
            ['titol' => 'Resultados del estudio multicéntrico', 'ponent' => 'Dra. '.$faker->lastName(), 'data' => '2026-09-14'],
        ];

        DB::transaction(function () use ($presentacions) {
            foreach ($presentacions as $dades) {
                $presentacio = Presentacio::create($dades);

                $ruta = "documents_pre/{$presentacio->pre_id}/documento.pdf";
                Storage::disk('local')->put($ruta, $this->pdfMinim());

                DocumentPre::create([
                    'pre_id' => $presentacio->pre_id,
                    'tipus' => 'presentacio',
                    'ruta' => $ruta,
                    'nom_original' => 'documento.pdf',
                ]);
            }
        });
    }

    private function dataAleatoriaUltimsMesos(Generator $faker): Carbon
    {
        return Carbon::instance($faker->dateTimeBetween('-8 months', 'now'));
    }

    private function dataDinsDelMes(Generator $faker, int $mesosAtras): Carbon
    {
        $inici = Carbon::today()->subMonths($mesosAtras)->startOfMonth();
        $fi = $inici->copy()->endOfMonth()->min(Carbon::now());

        return Carbon::instance($faker->dateTimeBetween($inici, $fi));
    }

    private function pdfMinim(): string
    {
        return <<<'PDF'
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
            << /Length 40 >>
            stream
            BT /F1 18 Tf 20 100 Td (Documento de prova) Tj ET
            endstream
            endobj
            trailer
            << /Root 1 0 R >>
            %%EOF
            PDF;
    }
}
