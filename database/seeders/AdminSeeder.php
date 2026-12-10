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
        $this->updateOrCreateAdmin('admin', '1234');
        $this->updateOrCreateAdmin('admin1', '12345');

        // Convierte a hash las contraseñas antiguas que aún estén en texto plano.
        Administrador::query()->each(function (Administrador $admin): void {
            if (! Hash::isHashed($admin->pwd)) {
                $admin->pwd = Hash::make($admin->pwd);
                $admin->save();
            }
        });
    }

    private function updateOrCreateAdmin(string $user, string $password): void
    {
        Administrador::updateOrCreate(
            ['user' => $user],
            [
                'pwd' => Hash::make($password),
            ],
        );
    }
}
