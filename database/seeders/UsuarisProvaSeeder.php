<?php

namespace Database\Seeders;

use App\Models\Familia;
use App\Models\Metge;
use App\Models\Pacient;
use App\Models\Usuari;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarisProvaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->crearMetge(
            correu: 'metge.comite@lald.local',
            nom: 'Dra. Comitè',
            hospital: 'Hospital Clínic',
            comiteExperts: true,
        );

        $this->crearMetge(
            correu: 'metge.sensecomite@lald.local',
            nom: 'Dr. Sense Comitè',
            hospital: 'Hospital de Sant Pau',
            comiteExperts: false,
        );

        $familiaActivaId = $this->crearFamilia(
            correu: 'familia.activa@lald.local',
            nom: 'Família Activa',
            poblacio: 'Barcelona',
            actiu: true,
        );

        Pacient::firstOrCreate(
            ['fam_id' => $familiaActivaId, 'nom' => 'Pacient de Prova'],
            ['data_naix' => '2015-06-10'],
        );

        $this->crearFamilia(
            correu: 'familia.inactiva@lald.local',
            nom: 'Família Inactiva',
            poblacio: 'Girona',
            actiu: false,
        );
    }

    private function crearMetge(string $correu, string $nom, string $hospital, bool $comiteExperts): void
    {
        if (Usuari::where('correu', $correu)->exists()) {
            return;
        }

        DB::transaction(function () use ($correu, $nom, $hospital, $comiteExperts) {
            $usuari = Usuari::create([
                'nom' => $nom,
                'correu' => $correu,
                'pwd' => Hash::make('prova1234'),
                'telefon' => '600000000',
                'rol' => 'metge',
                'actiu' => true,
            ]);

            Metge::create([
                'user_id' => $usuari->id,
                'hospital' => $hospital,
                'comite_experts' => $comiteExperts,
            ]);
        });
    }

    private function crearFamilia(string $correu, string $nom, string $poblacio, bool $actiu): int
    {
        $existent = Usuari::where('correu', $correu)->first();

        if ($existent !== null) {
            return $existent->id;
        }

        return DB::transaction(function () use ($correu, $nom, $poblacio, $actiu) {
            $usuari = Usuari::create([
                'nom' => $nom,
                'correu' => $correu,
                'pwd' => Hash::make('prova1234'),
                'telefon' => '600000001',
                'rol' => 'familia',
                'actiu' => $actiu,
            ]);

            Familia::create([
                'user_id' => $usuari->id,
                'poblacio' => $poblacio,
            ]);

            return $usuari->id;
        });
    }
}
