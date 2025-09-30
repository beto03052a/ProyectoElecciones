<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CircunscripcionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener IDs de municipios
        $municipios = DB::table('municipios')->pluck('id', 'codigo');

        $circunscripciones = [
            // La Paz - La Paz
            ['municipio' => 'LP0101', 'nombre' => 'Centro', 'codigo' => 'LP010101', 'electores' => 150000],
            ['municipio' => 'LP0101', 'nombre' => 'Zona Sur', 'codigo' => 'LP010102', 'electores' => 120000],
            ['municipio' => 'LP0101', 'nombre' => 'Zona Norte', 'codigo' => 'LP010103', 'electores' => 100000],
            ['municipio' => 'LP0101', 'nombre' => 'Zona Este', 'codigo' => 'LP010104', 'electores' => 80000],
            ['municipio' => 'LP0101', 'nombre' => 'Zona Oeste', 'codigo' => 'LP010105', 'electores' => 70000],
            ['municipio' => 'LP0101', 'nombre' => 'Mallasa', 'codigo' => 'LP010106', 'electores' => 50000],

            // La Paz - El Alto
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 1', 'codigo' => 'LP010501', 'electores' => 150000],
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 2', 'codigo' => 'LP010502', 'electores' => 120000],
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 3', 'codigo' => 'LP010503', 'electores' => 100000],
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 4', 'codigo' => 'LP010504', 'electores' => 80000],
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 5', 'codigo' => 'LP010505', 'electores' => 70000],
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 6', 'codigo' => 'LP010506', 'electores' => 50000],
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 7', 'codigo' => 'LP010507', 'electores' => 40000],
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 8', 'codigo' => 'LP010508', 'electores' => 30000],
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 9', 'codigo' => 'LP010509', 'electores' => 20000],
            ['municipio' => 'LP0105', 'nombre' => 'Distrito 10', 'codigo' => 'LP010510', 'electores' => 15000],

            // Santa Cruz - Santa Cruz de la Sierra
            ['municipio' => 'SC0101', 'nombre' => 'Centro', 'codigo' => 'SC010101', 'electores' => 200000],
            ['municipio' => 'SC0101', 'nombre' => 'Plan 3000', 'codigo' => 'SC010102', 'electores' => 150000],
            ['municipio' => 'SC0101', 'nombre' => 'Villa 1ro de Mayo', 'codigo' => 'SC010103', 'electores' => 120000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 4', 'codigo' => 'SC010104', 'electores' => 100000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 5', 'codigo' => 'SC010105', 'electores' => 80000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 6', 'codigo' => 'SC010106', 'electores' => 70000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 7', 'codigo' => 'SC010107', 'electores' => 60000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 8', 'codigo' => 'SC010108', 'electores' => 50000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 9', 'codigo' => 'SC010109', 'electores' => 40000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 10', 'codigo' => 'SC010110', 'electores' => 30000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 11', 'codigo' => 'SC010111', 'electores' => 25000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 12', 'codigo' => 'SC010112', 'electores' => 20000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 13', 'codigo' => 'SC010113', 'electores' => 15000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 14', 'codigo' => 'SC010114', 'electores' => 10000],
            ['municipio' => 'SC0101', 'nombre' => 'Distrito 15', 'codigo' => 'SC010115', 'electores' => 8000],

            // Cochabamba - Cochabamba
            ['municipio' => 'CB0101', 'nombre' => 'Centro', 'codigo' => 'CB010101', 'electores' => 120000],
            ['municipio' => 'CB0101', 'nombre' => 'Zona Sur', 'codigo' => 'CB010102', 'electores' => 100000],
            ['municipio' => 'CB0101', 'nombre' => 'Zona Norte', 'codigo' => 'CB010103', 'electores' => 80000],
            ['municipio' => 'CB0101', 'nombre' => 'Zona Este', 'codigo' => 'CB010104', 'electores' => 70000],
            ['municipio' => 'CB0101', 'nombre' => 'Zona Oeste', 'codigo' => 'CB010105', 'electores' => 60000],
            ['municipio' => 'CB0101', 'nombre' => 'Valle Alto', 'codigo' => 'CB010106', 'electores' => 50000],

            // Cochabamba - Quillacollo
            ['municipio' => 'CB0901', 'nombre' => 'Centro', 'codigo' => 'CB090101', 'electores' => 80000],
            ['municipio' => 'CB0901', 'nombre' => 'Zona Sur', 'codigo' => 'CB090102', 'electores' => 60000],
            ['municipio' => 'CB0901', 'nombre' => 'Zona Norte', 'codigo' => 'CB090103', 'electores' => 50000],
            ['municipio' => 'CB0901', 'nombre' => 'Zona Este', 'codigo' => 'CB090104', 'electores' => 40000],
            ['municipio' => 'CB0901', 'nombre' => 'Zona Oeste', 'codigo' => 'CB090105', 'electores' => 30000],

            // Potosí - Potosí
            ['municipio' => 'PT0101', 'nombre' => 'Centro', 'codigo' => 'PT010101', 'electores' => 50000],
            ['municipio' => 'PT0101', 'nombre' => 'Zona Sur', 'codigo' => 'PT010102', 'electores' => 40000],
            ['municipio' => 'PT0101', 'nombre' => 'Zona Norte', 'codigo' => 'PT010103', 'electores' => 30000],
            ['municipio' => 'PT0101', 'nombre' => 'Zona Este', 'codigo' => 'PT010104', 'electores' => 25000],
            ['municipio' => 'PT0101', 'nombre' => 'Zona Oeste', 'codigo' => 'PT010105', 'electores' => 20000],

            // Oruro - Oruro
            ['municipio' => 'OR0101', 'nombre' => 'Centro', 'codigo' => 'OR010101', 'electores' => 60000],
            ['municipio' => 'OR0101', 'nombre' => 'Zona Sur', 'codigo' => 'OR010102', 'electores' => 50000],
            ['municipio' => 'OR0101', 'nombre' => 'Zona Norte', 'codigo' => 'OR010103', 'electores' => 40000],
            ['municipio' => 'OR0101', 'nombre' => 'Zona Este', 'codigo' => 'OR010104', 'electores' => 30000],
            ['municipio' => 'OR0101', 'nombre' => 'Zona Oeste', 'codigo' => 'OR010105', 'electores' => 25000],

            // Chuquisaca - Sucre
            ['municipio' => 'CH0101', 'nombre' => 'Centro', 'codigo' => 'CH010101', 'electores' => 60000],
            ['municipio' => 'CH0101', 'nombre' => 'Zona Sur', 'codigo' => 'CH010102', 'electores' => 50000],
            ['municipio' => 'CH0101', 'nombre' => 'Zona Norte', 'codigo' => 'CH010103', 'electores' => 40000],
            ['municipio' => 'CH0101', 'nombre' => 'Zona Este', 'codigo' => 'CH010104', 'electores' => 30000],
            ['municipio' => 'CH0101', 'nombre' => 'Zona Oeste', 'codigo' => 'CH010105', 'electores' => 25000],

            // Tarija - Tarija
            ['municipio' => 'TJ0101', 'nombre' => 'Centro', 'codigo' => 'TJ010101', 'electores' => 50000],
            ['municipio' => 'TJ0101', 'nombre' => 'Zona Sur', 'codigo' => 'TJ010102', 'electores' => 40000],
            ['municipio' => 'TJ0101', 'nombre' => 'Zona Norte', 'codigo' => 'TJ010103', 'electores' => 30000],
            ['municipio' => 'TJ0101', 'nombre' => 'Zona Este', 'codigo' => 'TJ010104', 'electores' => 25000],
            ['municipio' => 'TJ0101', 'nombre' => 'Zona Oeste', 'codigo' => 'TJ010105', 'electores' => 20000],

            // Beni - Trinidad
            ['municipio' => 'BN0101', 'nombre' => 'Centro', 'codigo' => 'BN010101', 'electores' => 30000],
            ['municipio' => 'BN0101', 'nombre' => 'Zona Sur', 'codigo' => 'BN010102', 'electores' => 25000],
            ['municipio' => 'BN0101', 'nombre' => 'Zona Norte', 'codigo' => 'BN010103', 'electores' => 20000],
            ['municipio' => 'BN0101', 'nombre' => 'Zona Este', 'codigo' => 'BN010104', 'electores' => 15000],
            ['municipio' => 'BN0101', 'nombre' => 'Zona Oeste', 'codigo' => 'BN010105', 'electores' => 10000],

            // Beni - Riberalta
            ['municipio' => 'BN0201', 'nombre' => 'Centro', 'codigo' => 'BN020101', 'electores' => 35000],
            ['municipio' => 'BN0201', 'nombre' => 'Zona Sur', 'codigo' => 'BN020102', 'electores' => 30000],
            ['municipio' => 'BN0201', 'nombre' => 'Zona Norte', 'codigo' => 'BN020103', 'electores' => 25000],
            ['municipio' => 'BN0201', 'nombre' => 'Zona Este', 'codigo' => 'BN020104', 'electores' => 20000],
            ['municipio' => 'BN0201', 'nombre' => 'Zona Oeste', 'codigo' => 'BN020105', 'electores' => 15000],

            // Pando - Cobija
            ['municipio' => 'PD0101', 'nombre' => 'Centro', 'codigo' => 'PD010101', 'electores' => 15000],
            ['municipio' => 'PD0101', 'nombre' => 'Zona Sur', 'codigo' => 'PD010102', 'electores' => 10000],
            ['municipio' => 'PD0101', 'nombre' => 'Zona Norte', 'codigo' => 'PD010103', 'electores' => 8000],
            ['municipio' => 'PD0101', 'nombre' => 'Zona Este', 'codigo' => 'PD010104', 'electores' => 5000],
            ['municipio' => 'PD0101', 'nombre' => 'Zona Oeste', 'codigo' => 'PD010105', 'electores' => 3000],
        ];

        $circunscripcionesData = [];
        foreach ($circunscripciones as $circunscripcion) {
            $circunscripcionesData[] = [
                'municipio_id' => $municipios[$circunscripcion['municipio']],
                'nombre' => $circunscripcion['nombre'],
                'codigo' => $circunscripcion['codigo'],
                'numero_electores' => $circunscripcion['electores'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('circunscripciones')->insert($circunscripcionesData);
    }
}
