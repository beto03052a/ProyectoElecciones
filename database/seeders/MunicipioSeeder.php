<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MunicipioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener IDs de provincias
        $provincias = DB::table('provincias')->pluck('id', 'codigo');

        $municipios = [
            // La Paz - Murillo
            ['provincia' => 'LP01', 'nombre' => 'La Paz', 'codigo' => 'LP0101', 'poblacion' => 789541, 'electores' => 570123, 'codigo_postal' => '0001', 'latitud' => -16.5000, 'longitud' => -68.1500],
            ['provincia' => 'LP01', 'nombre' => 'Palca', 'codigo' => 'LP0102', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '0002', 'latitud' => -16.5833, 'longitud' => -67.9167],
            ['provincia' => 'LP01', 'nombre' => 'Mecapaca', 'codigo' => 'LP0103', 'poblacion' => 12000, 'electores' => 8654, 'codigo_postal' => '0003', 'latitud' => -16.6667, 'longitud' => -68.0000],
            ['provincia' => 'LP01', 'nombre' => 'Achocalla', 'codigo' => 'LP0104', 'poblacion' => 18000, 'electores' => 12987, 'codigo_postal' => '0004', 'latitud' => -16.4167, 'longitud' => -68.2500],
            ['provincia' => 'LP01', 'nombre' => 'El Alto', 'codigo' => 'LP0105', 'poblacion' => 848840, 'electores' => 612345, 'codigo_postal' => '0005', 'latitud' => -16.5000, 'longitud' => -68.1500],

            // La Paz - Omasuyos
            ['provincia' => 'LP02', 'nombre' => 'Achacachi', 'codigo' => 'LP0201', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '0006', 'latitud' => -16.0500, 'longitud' => -68.6833],
            ['provincia' => 'LP02', 'nombre' => 'Ancoraimes', 'codigo' => 'LP0202', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '0007', 'latitud' => -15.9167, 'longitud' => -68.7500],
            ['provincia' => 'LP02', 'nombre' => 'Chua Cocani', 'codigo' => 'LP0203', 'poblacion' => 8000, 'electores' => 5773, 'codigo_postal' => '0008', 'latitud' => -15.8333, 'longitud' => -68.8333],
            ['provincia' => 'LP02', 'nombre' => 'Huarina', 'codigo' => 'LP0204', 'poblacion' => 12000, 'electores' => 8654, 'codigo_postal' => '0009', 'latitud' => -16.0000, 'longitud' => -68.6667],
            ['provincia' => 'LP02', 'nombre' => 'Santiago de Huata', 'codigo' => 'LP0205', 'poblacion' => 10000, 'electores' => 7216, 'codigo_postal' => '0010', 'latitud' => -16.1667, 'longitud' => -68.5833],
            ['provincia' => 'LP02', 'nombre' => 'Huatajata', 'codigo' => 'LP0206', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '0011', 'latitud' => -16.2000, 'longitud' => -68.7000],

            // Santa Cruz - Andrés Ibáñez
            ['provincia' => 'SC01', 'nombre' => 'Santa Cruz de la Sierra', 'codigo' => 'SC0101', 'poblacion' => 1640000, 'electores' => 1187654, 'codigo_postal' => '1001', 'latitud' => -17.7833, 'longitud' => -63.1833],
            ['provincia' => 'SC01', 'nombre' => 'Cotoca', 'codigo' => 'SC0102', 'poblacion' => 45000, 'electores' => 32487, 'codigo_postal' => '1002', 'latitud' => -17.7500, 'longitud' => -63.0000],
            ['provincia' => 'SC01', 'nombre' => 'Porongo', 'codigo' => 'SC0103', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '1003', 'latitud' => -17.6667, 'longitud' => -63.2500],
            ['provincia' => 'SC01', 'nombre' => 'La Guardia', 'codigo' => 'SC0104', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '1004', 'latitud' => -17.9167, 'longitud' => -63.3333],
            ['provincia' => 'SC01', 'nombre' => 'El Torno', 'codigo' => 'SC0105', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '1005', 'latitud' => -17.8333, 'longitud' => -63.4167],

            // Santa Cruz - Warnes
            ['provincia' => 'SC02', 'nombre' => 'Warnes', 'codigo' => 'SC0201', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '1006', 'latitud' => -17.5000, 'longitud' => -63.1667],
            ['provincia' => 'SC02', 'nombre' => 'Okinawa Uno', 'codigo' => 'SC0202', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '1007', 'latitud' => -17.2500, 'longitud' => -63.0000],
            ['provincia' => 'SC02', 'nombre' => 'Colpa Bélgica', 'codigo' => 'SC0203', 'poblacion' => 8000, 'electores' => 5773, 'codigo_postal' => '1008', 'latitud' => -17.3333, 'longitud' => -63.2500],
            ['provincia' => 'SC02', 'nombre' => 'Mineros', 'codigo' => 'SC0204', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '1009', 'latitud' => -17.6667, 'longitud' => -63.0000],

            // Cochabamba - Cercado
            ['provincia' => 'CB01', 'nombre' => 'Cochabamba', 'codigo' => 'CB0101', 'poblacion' => 630000, 'electores' => 454321, 'codigo_postal' => '2001', 'latitud' => -17.3833, 'longitud' => -66.1667],
            ['provincia' => 'CB01', 'nombre' => 'Sacaba', 'codigo' => 'CB0102', 'poblacion' => 150000, 'electores' => 108324, 'codigo_postal' => '2002', 'latitud' => -17.4000, 'longitud' => -66.0333],
            ['provincia' => 'CB01', 'nombre' => 'Colcapirhua', 'codigo' => 'CB0103', 'poblacion' => 45000, 'electores' => 32487, 'codigo_postal' => '2003', 'latitud' => -17.4167, 'longitud' => -66.2500],
            ['provincia' => 'CB01', 'nombre' => 'Tiquipaya', 'codigo' => 'CB0104', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '2004', 'latitud' => -17.3333, 'longitud' => -66.2167],
            ['provincia' => 'CB01', 'nombre' => 'Vinto', 'codigo' => 'CB0105', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '2005', 'latitud' => -17.3833, 'longitud' => -66.3167],
            ['provincia' => 'CB01', 'nombre' => 'Sipe Sipe', 'codigo' => 'CB0106', 'poblacion' => 20000, 'electores' => 14432, 'codigo_postal' => '2006', 'latitud' => -17.4500, 'longitud' => -66.3500],

            // Cochabamba - Quillacollo
            ['provincia' => 'CB09', 'nombre' => 'Quillacollo', 'codigo' => 'CB0901', 'poblacion' => 340000, 'electores' => 245432, 'codigo_postal' => '2007', 'latitud' => -17.4167, 'longitud' => -66.2500],
            ['provincia' => 'CB09', 'nombre' => 'Sipe Sipe', 'codigo' => 'CB0902', 'poblacion' => 20000, 'electores' => 14432, 'codigo_postal' => '2008', 'latitud' => -17.4500, 'longitud' => -66.3500],
            ['provincia' => 'CB09', 'nombre' => 'Tiquipaya', 'codigo' => 'CB0903', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '2009', 'latitud' => -17.3333, 'longitud' => -66.2167],
            ['provincia' => 'CB09', 'nombre' => 'Vinto', 'codigo' => 'CB0904', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '2010', 'latitud' => -17.3833, 'longitud' => -66.3167],
            ['provincia' => 'CB09', 'nombre' => 'Colcapirhua', 'codigo' => 'CB0905', 'poblacion' => 45000, 'electores' => 32487, 'codigo_postal' => '2011', 'latitud' => -17.4167, 'longitud' => -66.2500],

            // Potosí - Tomas Frías
            ['provincia' => 'PT01', 'nombre' => 'Potosí', 'codigo' => 'PT0101', 'poblacion' => 176000, 'electores' => 127654, 'codigo_postal' => '3001', 'latitud' => -19.5833, 'longitud' => -65.7500],
            ['provincia' => 'PT01', 'nombre' => 'Tinguipaya', 'codigo' => 'PT0102', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '3002', 'latitud' => -19.5000, 'longitud' => -65.5000],
            ['provincia' => 'PT01', 'nombre' => 'Yocalla', 'codigo' => 'PT0103', 'poblacion' => 12000, 'electores' => 8654, 'codigo_postal' => '3003', 'latitud' => -19.6667, 'longitud' => -65.8333],
            ['provincia' => 'PT01', 'nombre' => 'Urmiri', 'codigo' => 'PT0104', 'poblacion' => 8000, 'electores' => 5773, 'codigo_postal' => '3004', 'latitud' => -19.7500, 'longitud' => -65.6667],

            // Oruro - Cercado
            ['provincia' => 'OR01', 'nombre' => 'Oruro', 'codigo' => 'OR0101', 'poblacion' => 264000, 'electores' => 190543, 'codigo_postal' => '4001', 'latitud' => -17.9833, 'longitud' => -67.1500],
            ['provincia' => 'OR01', 'nombre' => 'Caracollo', 'codigo' => 'OR0102', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '4002', 'latitud' => -17.6667, 'longitud' => -67.2500],
            ['provincia' => 'OR01', 'nombre' => 'El Choro', 'codigo' => 'OR0103', 'poblacion' => 8000, 'electores' => 5773, 'codigo_postal' => '4003', 'latitud' => -18.0000, 'longitud' => -67.0000],
            ['provincia' => 'OR01', 'nombre' => 'Soracachi', 'codigo' => 'OR0104', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '4004', 'latitud' => -17.8333, 'longitud' => -67.3333],

            // Chuquisaca - Oropeza
            ['provincia' => 'CH01', 'nombre' => 'Sucre', 'codigo' => 'CH0101', 'poblacion' => 241000, 'electores' => 173987, 'codigo_postal' => '5001', 'latitud' => -19.0500, 'longitud' => -65.2500],
            ['provincia' => 'CH01', 'nombre' => 'Yotala', 'codigo' => 'CH0102', 'poblacion' => 8000, 'electores' => 5773, 'codigo_postal' => '5002', 'latitud' => -19.1667, 'longitud' => -65.1667],
            ['provincia' => 'CH01', 'nombre' => 'Poroma', 'codigo' => 'CH0103', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '5003', 'latitud' => -19.0000, 'longitud' => -65.0000],

            // Tarija - Cercado
            ['provincia' => 'TJ01', 'nombre' => 'Tarija', 'codigo' => 'TJ0101', 'poblacion' => 205000, 'electores' => 147876, 'codigo_postal' => '6001', 'latitud' => -21.5333, 'longitud' => -64.7333],
            ['provincia' => 'TJ01', 'nombre' => 'Uriondo', 'codigo' => 'TJ0102', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '6002', 'latitud' => -21.6667, 'longitud' => -64.5000],
            ['provincia' => 'TJ01', 'nombre' => 'Yunchará', 'codigo' => 'TJ0103', 'poblacion' => 8000, 'electores' => 5773, 'codigo_postal' => '6003', 'latitud' => -21.7500, 'longitud' => -64.8333],

            // Beni - Cercado
            ['provincia' => 'BN01', 'nombre' => 'Trinidad', 'codigo' => 'BN0101', 'poblacion' => 111000, 'electores' => 80143, 'codigo_postal' => '7001', 'latitud' => -14.8333, 'longitud' => -64.9000],
            ['provincia' => 'BN01', 'nombre' => 'San Javier', 'codigo' => 'BN0102', 'poblacion' => 12000, 'electores' => 8654, 'codigo_postal' => '7002', 'latitud' => -14.6667, 'longitud' => -64.7500],

            // Beni - Vaca Díez
            ['provincia' => 'BN02', 'nombre' => 'Riberalta', 'codigo' => 'BN0201', 'poblacion' => 130000, 'electores' => 93876, 'codigo_postal' => '7003', 'latitud' => -11.0000, 'longitud' => -66.0000],
            ['provincia' => 'BN02', 'nombre' => 'Guayaramerín', 'codigo' => 'BN0202', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '7004', 'latitud' => -10.8333, 'longitud' => -65.3333],

            // Pando - Nicolás Suárez
            ['provincia' => 'PD01', 'nombre' => 'Cobija', 'codigo' => 'PD0101', 'poblacion' => 44000, 'electores' => 31765, 'codigo_postal' => '8001', 'latitud' => -11.0167, 'longitud' => -68.7500],
            ['provincia' => 'PD01', 'nombre' => 'Porvenir', 'codigo' => 'PD0102', 'poblacion' => 8000, 'electores' => 5773, 'codigo_postal' => '8002', 'latitud' => -11.1667, 'longitud' => -68.5000],
            ['provincia' => 'PD01', 'nombre' => 'Bella Flor', 'codigo' => 'PD0103', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '8003', 'latitud' => -11.3333, 'longitud' => -68.6667],
        ];

        $municipiosData = [];
        foreach ($municipios as $municipio) {
            $municipiosData[] = [
                'provincia_id' => $provincias[$municipio['provincia']],
                'nombre' => $municipio['nombre'],
                'codigo' => $municipio['codigo'],
                'poblacion_total' => $municipio['poblacion'],
                'numero_electores' => $municipio['electores'],
                'codigo_postal' => $municipio['codigo_postal'],
                'latitud' => $municipio['latitud'],
                'longitud' => $municipio['longitud'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('municipios')->insert($municipiosData);
    }
}
