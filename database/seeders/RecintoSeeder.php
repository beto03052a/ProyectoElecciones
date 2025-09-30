<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecintoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener IDs de circunscripciones
        $circunscripciones = DB::table('circunscripciones')->pluck('id', 'codigo');

        $recintos = [
            // La Paz - Centro
            ['circunscripcion' => 'LP010101', 'nombre' => 'Colegio San Calixto', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01010101'],
            ['circunscripcion' => 'LP010101', 'nombre' => 'Colegio La Salle', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01010102'],
            ['circunscripcion' => 'LP010101', 'nombre' => 'Colegio San Ignacio', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01010103'],
            ['circunscripcion' => 'LP010101', 'nombre' => 'Colegio San Agustín', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01010104'],
            ['circunscripcion' => 'LP010101', 'nombre' => 'Colegio San José', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01010105'],

            // La Paz - Zona Sur
            ['circunscripcion' => 'LP010102', 'nombre' => 'Colegio San Antonio', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01010201'],
            ['circunscripcion' => 'LP010102', 'nombre' => 'Colegio San Francisco', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01010202'],
            ['circunscripcion' => 'LP010102', 'nombre' => 'Colegio San Pedro', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01010203'],
            ['circunscripcion' => 'LP010102', 'nombre' => 'Colegio San Pablo', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01010204'],
            ['circunscripcion' => 'LP010102', 'nombre' => 'Colegio San Marcos', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01010205'],

            // La Paz - Zona Norte
            ['circunscripcion' => 'LP010103', 'nombre' => 'Colegio San Lucas', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01010301'],
            ['circunscripcion' => 'LP010103', 'nombre' => 'Colegio San Mateo', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01010302'],
            ['circunscripcion' => 'LP010103', 'nombre' => 'Colegio San Juan', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01010303'],
            ['circunscripcion' => 'LP010103', 'nombre' => 'Colegio San Andrés', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01010304'],
            ['circunscripcion' => 'LP010103', 'nombre' => 'Colegio San Felipe', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01010305'],

            // El Alto - Distrito 1
            ['circunscripcion' => 'LP010501', 'nombre' => 'Colegio El Alto', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01050101'],
            ['circunscripcion' => 'LP010501', 'nombre' => 'Colegio Villa Esperanza', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01050102'],
            ['circunscripcion' => 'LP010501', 'nombre' => 'Colegio Villa Adela', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01050103'],
            ['circunscripcion' => 'LP010501', 'nombre' => 'Colegio Villa Dolores', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01050104'],
            ['circunscripcion' => 'LP010501', 'nombre' => 'Colegio Villa Esperanza', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01050105'],

            // El Alto - Distrito 2
            ['circunscripcion' => 'LP010502', 'nombre' => 'Colegio Villa Adela', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01050201'],
            ['circunscripcion' => 'LP010502', 'nombre' => 'Colegio Villa Dolores', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01050202'],
            ['circunscripcion' => 'LP010502', 'nombre' => 'Colegio Villa Esperanza', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01050203'],
            ['circunscripcion' => 'LP010502', 'nombre' => 'Colegio Villa Adela', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'LP01050204'],
            ['circunscripcion' => 'LP010502', 'nombre' => 'Colegio Villa Dolores', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'LP01050205'],

            // Santa Cruz - Centro
            ['circunscripcion' => 'SC010101', 'nombre' => 'Colegio San Antonio', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'SC01010101'],
            ['circunscripcion' => 'SC010101', 'nombre' => 'Colegio San Francisco', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'SC01010102'],
            ['circunscripcion' => 'SC010101', 'nombre' => 'Colegio San Pedro', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'SC01010103'],
            ['circunscripcion' => 'SC010101', 'nombre' => 'Colegio San Pablo', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'SC01010104'],
            ['circunscripcion' => 'SC010101', 'nombre' => 'Colegio San Marcos', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'SC01010105'],

            // Santa Cruz - Plan 3000
            ['circunscripcion' => 'SC010102', 'nombre' => 'Colegio Plan 3000', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'SC01010201'],
            ['circunscripcion' => 'SC010102', 'nombre' => 'Colegio Villa 1ro de Mayo', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'SC01010202'],
            ['circunscripcion' => 'SC010102', 'nombre' => 'Colegio Plan 3000', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'SC01010203'],
            ['circunscripcion' => 'SC010102', 'nombre' => 'Colegio Villa 1ro de Mayo', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'SC01010204'],
            ['circunscripcion' => 'SC010102', 'nombre' => 'Colegio Plan 3000', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'SC01010205'],

            // Cochabamba - Centro
            ['circunscripcion' => 'CB010101', 'nombre' => 'Colegio San Antonio', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'CB01010101'],
            ['circunscripcion' => 'CB010101', 'nombre' => 'Colegio San Francisco', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'CB01010102'],
            ['circunscripcion' => 'CB010101', 'nombre' => 'Colegio San Pedro', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'CB01010103'],
            ['circunscripcion' => 'CB010101', 'nombre' => 'Colegio San Pablo', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'CB01010104'],
            ['circunscripcion' => 'CB010101', 'nombre' => 'Colegio San Marcos', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'CB01010105'],

            // Cochabamba - Zona Sur
            ['circunscripcion' => 'CB010102', 'nombre' => 'Colegio San Lucas', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'CB01010201'],
            ['circunscripcion' => 'CB010102', 'nombre' => 'Colegio San Mateo', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'CB01010202'],
            ['circunscripcion' => 'CB010102', 'nombre' => 'Colegio San Juan', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'CB01010203'],
            ['circunscripcion' => 'CB010102', 'nombre' => 'Colegio San Andrés', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'CB01010204'],
            ['circunscripcion' => 'CB010102', 'nombre' => 'Colegio San Felipe', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'CB01010205'],

            // Potosí - Centro
            ['circunscripcion' => 'PT010101', 'nombre' => 'Colegio San Antonio', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'PT01010101'],
            ['circunscripcion' => 'PT010101', 'nombre' => 'Colegio San Francisco', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'PT01010102'],
            ['circunscripcion' => 'PT010101', 'nombre' => 'Colegio San Pedro', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'PT01010103'],
            ['circunscripcion' => 'PT010101', 'nombre' => 'Colegio San Pablo', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'PT01010104'],
            ['circunscripcion' => 'PT010101', 'nombre' => 'Colegio San Marcos', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'PT01010105'],

            // Oruro - Centro
            ['circunscripcion' => 'OR010101', 'nombre' => 'Colegio San Antonio', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'OR01010101'],
            ['circunscripcion' => 'OR010101', 'nombre' => 'Colegio San Francisco', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'OR01010102'],
            ['circunscripcion' => 'OR010101', 'nombre' => 'Colegio San Pedro', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'OR01010103'],
            ['circunscripcion' => 'OR010101', 'nombre' => 'Colegio San Pablo', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'OR01010104'],
            ['circunscripcion' => 'OR010101', 'nombre' => 'Colegio San Marcos', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'OR01010105'],

            // Chuquisaca - Centro
            ['circunscripcion' => 'CH010101', 'nombre' => 'Colegio San Antonio', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'CH01010101'],
            ['circunscripcion' => 'CH010101', 'nombre' => 'Colegio San Francisco', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'CH01010102'],
            ['circunscripcion' => 'CH010101', 'nombre' => 'Colegio San Pedro', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'CH01010103'],
            ['circunscripcion' => 'CH010101', 'nombre' => 'Colegio San Pablo', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'CH01010104'],
            ['circunscripcion' => 'CH010101', 'nombre' => 'Colegio San Marcos', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'CH01010105'],

            // Tarija - Centro
            ['circunscripcion' => 'TJ010101', 'nombre' => 'Colegio San Antonio', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'TJ01010101'],
            ['circunscripcion' => 'TJ010101', 'nombre' => 'Colegio San Francisco', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'TJ01010102'],
            ['circunscripcion' => 'TJ010101', 'nombre' => 'Colegio San Pedro', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'TJ01010103'],
            ['circunscripcion' => 'TJ010101', 'nombre' => 'Colegio San Pablo', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'TJ01010104'],
            ['circunscripcion' => 'TJ010101', 'nombre' => 'Colegio San Marcos', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'TJ01010105'],

            // Beni - Centro
            ['circunscripcion' => 'BN010101', 'nombre' => 'Colegio San Antonio', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'BN01010101'],
            ['circunscripcion' => 'BN010101', 'nombre' => 'Colegio San Francisco', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'BN01010102'],
            ['circunscripcion' => 'BN010101', 'nombre' => 'Colegio San Pedro', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'BN01010103'],
            ['circunscripcion' => 'BN010101', 'nombre' => 'Colegio San Pablo', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'BN01010104'],
            ['circunscripcion' => 'BN010101', 'nombre' => 'Colegio San Marcos', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'BN01010105'],

            // Pando - Centro
            ['circunscripcion' => 'PD010101', 'nombre' => 'Colegio San Antonio', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'PD01010101'],
            ['circunscripcion' => 'PD010101', 'nombre' => 'Colegio San Francisco', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'PD01010102'],
            ['circunscripcion' => 'PD010101', 'nombre' => 'Colegio San Pedro', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'PD01010103'],
            ['circunscripcion' => 'PD010101', 'nombre' => 'Colegio San Pablo', 'direccion' => 'Av. 6 de Agosto esq. Belisario Salinas', 'codigo' => 'PD01010104'],
            ['circunscripcion' => 'PD010101', 'nombre' => 'Colegio San Marcos', 'direccion' => 'Av. 6 de Agosto esq. Otero de la Vega', 'codigo' => 'PD01010105'],
        ];

        $recintosData = [];
        foreach ($recintos as $recinto) {
            $recintosData[] = [
                'circunscripcion_id' => $circunscripciones[$recinto['circunscripcion']],
                'nombre' => $recinto['nombre'],
                'direccion' => $recinto['direccion'],
                'codigo' => $recinto['codigo'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('recintos')->insert($recintosData);
    }
}
