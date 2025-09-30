<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departamentos = [
            [
                'nombre' => 'La Paz',
                'codigo' => 'LP',
                'poblacion_total' => 2703509,
                'numero_electores' => 1954321,
                'codigo_postal' => '0000',
                'latitud' => -16.5000,
                'longitud' => -68.1500,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Santa Cruz',
                'codigo' => 'SC',
                'poblacion_total' => 2655084,
                'numero_electores' => 1897654,
                'codigo_postal' => '0000',
                'latitud' => -17.7833,
                'longitud' => -63.1833,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Cochabamba',
                'codigo' => 'CB',
                'poblacion_total' => 1758143,
                'numero_electores' => 1254321,
                'codigo_postal' => '0000',
                'latitud' => -17.3833,
                'longitud' => -66.1667,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Potosí',
                'codigo' => 'PT',
                'poblacion_total' => 823517,
                'numero_electores' => 587654,
                'codigo_postal' => '0000',
                'latitud' => -19.5833,
                'longitud' => -65.7500,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Oruro',
                'codigo' => 'OR',
                'poblacion_total' => 494178,
                'numero_electores' => 352109,
                'codigo_postal' => '0000',
                'latitud' => -17.9833,
                'longitud' => -67.1500,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Chuquisaca',
                'codigo' => 'CH',
                'poblacion_total' => 576153,
                'numero_electores' => 410987,
                'codigo_postal' => '0000',
                'latitud' => -19.0500,
                'longitud' => -65.2500,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Tarija',
                'codigo' => 'TJ',
                'poblacion_total' => 482196,
                'numero_electores' => 343876,
                'codigo_postal' => '0000',
                'latitud' => -21.5333,
                'longitud' => -64.7333,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Beni',
                'codigo' => 'BN',
                'poblacion_total' => 421196,
                'numero_electores' => 300543,
                'codigo_postal' => '0000',
                'latitud' => -14.8333,
                'longitud' => -64.9000,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Pando',
                'codigo' => 'PD',
                'poblacion_total' => 110436,
                'numero_electores' => 78921,
                'codigo_postal' => '0000',
                'latitud' => -11.0167,
                'longitud' => -68.7500,
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('departamentos')->insert($departamentos);
    }
}
