<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear un usuario de prueba
        User::factory()->create([
            'nombre' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'id_rol' => 1, // Asegúrate de que exista el rol con id 1
        ]);

        // Llamar a otros seeders
        $this->call(SensorSeeder::class);
    }
}
