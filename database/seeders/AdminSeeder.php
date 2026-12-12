<?php

namespace Database\Seeders;

use App\Models\Administrador;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->updateOrCreateAdmin('admin', 'admin@lald.local', '1234');
        $this->updateOrCreateAdmin('admin1', 'admin1@lald.local', '12345');
    }

    private function updateOrCreateAdmin(string $user, string $correu, string $password): void
    {
        Administrador::updateOrCreate(
            ['user' => $user],
            [
                'correu' => $correu,
                'pwd' => Hash::make($password),
            ],
        );
    }
}
