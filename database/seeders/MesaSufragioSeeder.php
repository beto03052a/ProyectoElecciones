<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MesaSufragioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener IDs de recintos
        $recintos = DB::table('recintos')->pluck('id', 'codigo');

        $mesas = [];
        $numeroMesa = 1;

        // Crear 16 mesas por recinto (como está en el sistema actual)
        foreach ($recintos as $codigoRecinto => $recintoId) {
            for ($i = 1; $i <= 16; $i++) {
                $mesas[] = [
                    'recinto_id' => $recintoId,
                    'numero_mesa' => $numeroMesa,
                    'cantidad_electores' => rand(200, 240), // Entre 200 y 240 electores por mesa
                    'presidente_nombre' => 'Presidente Mesa ' . $numeroMesa,
                    'secretario_nombre' => 'Secretario Mesa ' . $numeroMesa,
                    'activa' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $numeroMesa++;
            }
        }

        DB::table('mesas_sufragio')->insert($mesas);
    }
}
