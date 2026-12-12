<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServeiSeeder extends Seeder
{
    public function run(): void
    {
        $serveis = ['Suport psicològic', 'Suport social', 'Assessorament clínic'];

        foreach ($serveis as $tipus) {
            $existeix = DB::table('serveis')->where('tipus', $tipus)->exists();

            if (! $existeix) {
                DB::table('serveis')->insert([
                    'tipus'      => $tipus,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
