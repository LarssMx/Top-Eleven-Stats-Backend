<?php

namespace Database\Seeders;

// use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // De esta forma se pueden crear 10 usuarios de prueba utilizando la fábrica de usuarios
        // ! User::factory(10)->create();

        // Anterior mente se usaba esto como seeder para poblar unicamente la tabla de usuarios
        // ! User::factory()->create([
        // !     'full_name' => 'Administrator',
        // !     'email' => 'admin@topes.com.mx',
        // !     'password' => 'admin#2026'
        // ! ]);

        // Ahora para llamar a los seeders específicos, se hace de esta forma
        $this->call([
            CountriesSeeder::class, // 1. Primer países (para que existan los IDs)
            UserSeeder::class,      // 2. Segundo el usuario esto por que el seeder de usuario crea 2 usuario con country_id
            ClubSeeder::class,      // 3. DESPUÉS el club (que necesita el country_id)
            // PlayerSeeder::class,    // 4. AL FINAL los jugadores
            PositionSeeder::class,
        ]);
    }
}
