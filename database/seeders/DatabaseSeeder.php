<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Seeders geográficos (en orden de dependencias)
            DepartamentoSeeder::class,
            ProvinciaSeeder::class,
            MunicipioSeeder::class,
            CircunscripcionSeeder::class,
            RecintoSeeder::class,
            MesaSufragioSeeder::class,
            
            // Seeders del sistema
            UserSeeder::class,
            ElectionSeeder::class,
        ]);
    }
}
