<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener IDs de departamentos
        $departamentos = DB::table('departamentos')->pluck('id', 'codigo');

        $provincias = [
            // La Paz
            ['departamento' => 'LP', 'nombre' => 'Murillo', 'codigo' => 'LP01', 'poblacion' => 848840, 'electores' => 612345, 'codigo_postal' => '0001', 'latitud' => -16.5000, 'longitud' => -68.1500],
            ['departamento' => 'LP', 'nombre' => 'Omasuyos', 'codigo' => 'LP02', 'poblacion' => 85000, 'electores' => 61234, 'codigo_postal' => '0002', 'latitud' => -15.9167, 'longitud' => -68.7500],
            ['departamento' => 'LP', 'nombre' => 'Pacajes', 'codigo' => 'LP03', 'poblacion' => 55000, 'electores' => 39654, 'codigo_postal' => '0003', 'latitud' => -17.5000, 'longitud' => -68.0000],
            ['departamento' => 'LP', 'nombre' => 'Larecaja', 'codigo' => 'LP04', 'poblacion' => 86000, 'electores' => 62043, 'codigo_postal' => '0004', 'latitud' => -15.7500, 'longitud' => -68.2500],
            ['departamento' => 'LP', 'nombre' => 'Ingavi', 'codigo' => 'LP05', 'poblacion' => 134000, 'electores' => 96789, 'codigo_postal' => '0005', 'latitud' => -16.8333, 'longitud' => -68.6667],
            ['departamento' => 'LP', 'nombre' => 'Loayza', 'codigo' => 'LP06', 'poblacion' => 45000, 'electores' => 32456, 'codigo_postal' => '0006', 'latitud' => -16.9167, 'longitud' => -67.9167],
            ['departamento' => 'LP', 'nombre' => 'Inquisivi', 'codigo' => 'LP07', 'poblacion' => 66000, 'electores' => 47654, 'codigo_postal' => '0007', 'latitud' => -16.7500, 'longitud' => -67.2500],
            ['departamento' => 'LP', 'nombre' => 'Sud Yungas', 'codigo' => 'LP08', 'poblacion' => 87000, 'electores' => 62834, 'codigo_postal' => '0008', 'latitud' => -16.2500, 'longitud' => -67.5000],
            ['departamento' => 'LP', 'nombre' => 'Los Andes', 'codigo' => 'LP09', 'poblacion' => 77000, 'electores' => 55678, 'codigo_postal' => '0009', 'latitud' => -16.1667, 'longitud' => -68.1667],
            ['departamento' => 'LP', 'nombre' => 'Aroma', 'codigo' => 'LP10', 'poblacion' => 86000, 'electores' => 62123, 'codigo_postal' => '0010', 'latitud' => -17.2500, 'longitud' => -67.7500],
            ['departamento' => 'LP', 'nombre' => 'Nor Yungas', 'codigo' => 'LP11', 'poblacion' => 36000, 'electores' => 25987, 'codigo_postal' => '0011', 'latitud' => -16.1667, 'longitud' => -67.7500],
            ['departamento' => 'LP', 'nombre' => 'Abel Iturralde', 'codigo' => 'LP12', 'poblacion' => 18000, 'electores' => 12987, 'codigo_postal' => '0012', 'latitud' => -12.5000, 'longitud' => -68.0000],
            ['departamento' => 'LP', 'nombre' => 'Bautista Saavedra', 'codigo' => 'LP13', 'poblacion' => 12000, 'electores' => 8654, 'codigo_postal' => '0013', 'latitud' => -15.0000, 'longitud' => -68.5000],
            ['departamento' => 'LP', 'nombre' => 'Manco Kapac', 'codigo' => 'LP14', 'poblacion' => 15000, 'electores' => 10832, 'codigo_postal' => '0014', 'latitud' => -16.0000, 'longitud' => -69.0000],
            ['departamento' => 'LP', 'nombre' => 'Gualberto Villarroel', 'codigo' => 'LP15', 'poblacion' => 17000, 'electores' => 12276, 'codigo_postal' => '0015', 'latitud' => -17.0000, 'longitud' => -68.0000],
            ['departamento' => 'LP', 'nombre' => 'General José Manuel Pando', 'codigo' => 'LP16', 'poblacion' => 6000, 'electores' => 4321, 'codigo_postal' => '0016', 'latitud' => -12.0000, 'longitud' => -68.5000],
            ['departamento' => 'LP', 'nombre' => 'Caranavi', 'codigo' => 'LP17', 'poblacion' => 59000, 'electores' => 42567, 'codigo_postal' => '0017', 'latitud' => -15.8333, 'longitud' => -67.5833],
            ['departamento' => 'LP', 'nombre' => 'Franz Tamayo', 'codigo' => 'LP18', 'poblacion' => 19000, 'electores' => 13721, 'codigo_postal' => '0018', 'latitud' => -14.8333, 'longitud' => -68.8333],
            ['departamento' => 'LP', 'nombre' => 'Eliodoro Camacho', 'codigo' => 'LP19', 'poblacion' => 54000, 'electores' => 38976, 'codigo_postal' => '0019', 'latitud' => -15.5000, 'longitud' => -69.0000],
            ['departamento' => 'LP', 'nombre' => 'José Ramón Loayza', 'codigo' => 'LP20', 'poblacion' => 40000, 'electores' => 28876, 'codigo_postal' => '0020', 'latitud' => -16.5000, 'longitud' => -67.5000],

            // Santa Cruz
            ['departamento' => 'SC', 'nombre' => 'Andrés Ibáñez', 'codigo' => 'SC01', 'poblacion' => 1640000, 'electores' => 1187654, 'codigo_postal' => '1001', 'latitud' => -17.7833, 'longitud' => -63.1833],
            ['departamento' => 'SC', 'nombre' => 'Warnes', 'codigo' => 'SC02', 'poblacion' => 53000, 'electores' => 38234, 'codigo_postal' => '1002', 'latitud' => -17.5000, 'longitud' => -63.1667],
            ['departamento' => 'SC', 'nombre' => 'Velasco', 'codigo' => 'SC03', 'poblacion' => 65000, 'electores' => 46987, 'codigo_postal' => '1003', 'latitud' => -15.5000, 'longitud' => -61.0000],
            ['departamento' => 'SC', 'nombre' => 'Ichilo', 'codigo' => 'SC04', 'poblacion' => 82000, 'electores' => 59234, 'codigo_postal' => '1004', 'latitud' => -17.0000, 'longitud' => -64.0000],
            ['departamento' => 'SC', 'nombre' => 'Chiquitos', 'codigo' => 'SC05', 'poblacion' => 70000, 'electores' => 50543, 'codigo_postal' => '1005', 'latitud' => -17.5000, 'longitud' => -61.5000],
            ['departamento' => 'SC', 'nombre' => 'Sara', 'codigo' => 'SC06', 'poblacion' => 42000, 'electores' => 30321, 'codigo_postal' => '1006', 'latitud' => -17.2500, 'longitud' => -63.5000],
            ['departamento' => 'SC', 'nombre' => 'Cordillera', 'codigo' => 'SC07', 'poblacion' => 108000, 'electores' => 77987, 'codigo_postal' => '1007', 'latitud' => -18.0000, 'longitud' => -61.0000],
            ['departamento' => 'SC', 'nombre' => 'Vallegrande', 'codigo' => 'SC08', 'poblacion' => 27000, 'electores' => 19487, 'codigo_postal' => '1008', 'latitud' => -18.5000, 'longitud' => -64.0000],
            ['departamento' => 'SC', 'nombre' => 'Florida', 'codigo' => 'SC09', 'poblacion' => 32000, 'electores' => 23109, 'codigo_postal' => '1009', 'latitud' => -18.3333, 'longitud' => -63.8333],
            ['departamento' => 'SC', 'nombre' => 'Obispo Santistevan', 'codigo' => 'SC10', 'poblacion' => 180000, 'electores' => 129876, 'codigo_postal' => '1010', 'latitud' => -17.2500, 'longitud' => -63.2500],
            ['departamento' => 'SC', 'nombre' => 'Ñuflo de Chávez', 'codigo' => 'SC11', 'poblacion' => 116000, 'electores' => 83765, 'codigo_postal' => '1011', 'latitud' => -16.0000, 'longitud' => -62.0000],
            ['departamento' => 'SC', 'nombre' => 'Ángel Sandoval', 'codigo' => 'SC12', 'poblacion' => 14000, 'electores' => 10109, 'codigo_postal' => '1012', 'latitud' => -17.0000, 'longitud' => -58.0000],
            ['departamento' => 'SC', 'nombre' => 'Manuel María Caballero', 'codigo' => 'SC13', 'poblacion' => 22000, 'electores' => 15876, 'codigo_postal' => '1013', 'latitud' => -18.0000, 'longitud' => -64.0000],
            ['departamento' => 'SC', 'nombre' => 'Germán Busch', 'codigo' => 'SC14', 'poblacion' => 37000, 'electores' => 26721, 'codigo_postal' => '1014', 'latitud' => -17.5000, 'longitud' => -58.0000],
            ['departamento' => 'SC', 'nombre' => 'Guarayos', 'codigo' => 'SC15', 'poblacion' => 45000, 'electores' => 32487, 'codigo_postal' => '1015', 'latitud' => -15.5000, 'longitud' => -63.0000],

            // Cochabamba
            ['departamento' => 'CB', 'nombre' => 'Cercado', 'codigo' => 'CB01', 'poblacion' => 630000, 'electores' => 454321, 'codigo_postal' => '2001', 'latitud' => -17.3833, 'longitud' => -66.1667],
            ['departamento' => 'CB', 'nombre' => 'Campero', 'codigo' => 'CB02', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '2002', 'latitud' => -18.0000, 'longitud' => -65.0000],
            ['departamento' => 'CB', 'nombre' => 'Ayopaya', 'codigo' => 'CB03', 'poblacion' => 60000, 'electores' => 43287, 'codigo_postal' => '2003', 'latitud' => -16.5000, 'longitud' => -66.5000],
            ['departamento' => 'CB', 'nombre' => 'Esteban Arce', 'codigo' => 'CB04', 'poblacion' => 32000, 'electores' => 23098, 'codigo_postal' => '2004', 'latitud' => -17.5000, 'longitud' => -66.0000],
            ['departamento' => 'CB', 'nombre' => 'Arani', 'codigo' => 'CB05', 'poblacion' => 18000, 'electores' => 12987, 'codigo_postal' => '2005', 'latitud' => -17.5833, 'longitud' => -65.7500],
            ['departamento' => 'CB', 'nombre' => 'Arque', 'codigo' => 'CB06', 'poblacion' => 20000, 'electores' => 14432, 'codigo_postal' => '2006', 'latitud' => -17.7500, 'longitud' => -66.5000],
            ['departamento' => 'CB', 'nombre' => 'Capinota', 'codigo' => 'CB07', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '2007', 'latitud' => -17.7500, 'longitud' => -66.2500],
            ['departamento' => 'CB', 'nombre' => 'German Jordan', 'codigo' => 'CB08', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '2008', 'latitud' => -17.5000, 'longitud' => -65.5000],
            ['departamento' => 'CB', 'nombre' => 'Quillacollo', 'codigo' => 'CB09', 'poblacion' => 340000, 'electores' => 245432, 'codigo_postal' => '2009', 'latitud' => -17.4167, 'longitud' => -66.2500],
            ['departamento' => 'CB', 'nombre' => 'Chapare', 'codigo' => 'CB10', 'poblacion' => 260000, 'electores' => 187654, 'codigo_postal' => '2010', 'latitud' => -16.5000, 'longitud' => -65.5000],
            ['departamento' => 'CB', 'nombre' => 'Tapacarí', 'codigo' => 'CB11', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '2011', 'latitud' => -17.5000, 'longitud' => -66.7500],
            ['departamento' => 'CB', 'nombre' => 'Carrasco', 'codigo' => 'CB12', 'poblacion' => 135000, 'electores' => 97432, 'codigo_postal' => '2012', 'latitud' => -17.0000, 'longitud' => -64.5000],
            ['departamento' => 'CB', 'nombre' => 'Mizque', 'codigo' => 'CB13', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '2013', 'latitud' => -17.9167, 'longitud' => -65.3333],
            ['departamento' => 'CB', 'nombre' => 'Punata', 'codigo' => 'CB14', 'poblacion' => 50000, 'electores' => 36087, 'codigo_postal' => '2014', 'latitud' => -17.5000, 'longitud' => -65.8333],
            ['departamento' => 'CB', 'nombre' => 'Bolívar', 'codigo' => 'CB15', 'poblacion' => 6000, 'electores' => 4321, 'codigo_postal' => '2015', 'latitud' => -18.0000, 'longitud' => -66.0000],
            ['departamento' => 'CB', 'nombre' => 'Tiraque', 'codigo' => 'CB16', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '2016', 'latitud' => -17.4167, 'longitud' => -65.7500],

            // Potosí
            ['departamento' => 'PT', 'nombre' => 'Tomas Frías', 'codigo' => 'PT01', 'poblacion' => 176000, 'electores' => 127654, 'codigo_postal' => '3001', 'latitud' => -19.5833, 'longitud' => -65.7500],
            ['departamento' => 'PT', 'nombre' => 'Rafael Bustillo', 'codigo' => 'PT02', 'poblacion' => 76000, 'electores' => 54876, 'codigo_postal' => '3002', 'latitud' => -18.5000, 'longitud' => -66.0000],
            ['departamento' => 'PT', 'nombre' => 'Cornelio Saavedra', 'codigo' => 'PT03', 'poblacion' => 58000, 'electores' => 41876, 'codigo_postal' => '3003', 'latitud' => -19.0000, 'longitud' => -65.5000],
            ['departamento' => 'PT', 'nombre' => 'Chayanta', 'codigo' => 'PT04', 'poblacion' => 90000, 'electores' => 64987, 'codigo_postal' => '3004', 'latitud' => -18.5000, 'longitud' => -66.5000],
            ['departamento' => 'PT', 'nombre' => 'Charcas', 'codigo' => 'PT05', 'poblacion' => 38000, 'electores' => 27432, 'codigo_postal' => '3005', 'latitud' => -18.7500, 'longitud' => -65.7500],
            ['departamento' => 'PT', 'nombre' => 'Nor Chichas', 'codigo' => 'PT06', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '3006', 'latitud' => -20.0000, 'longitud' => -65.5000],
            ['departamento' => 'PT', 'nombre' => 'Alonso de Ibáñez', 'codigo' => 'PT07', 'poblacion' => 27000, 'electores' => 19487, 'codigo_postal' => '3007', 'latitud' => -18.5000, 'longitud' => -66.0000],
            ['departamento' => 'PT', 'nombre' => 'Sur Chichas', 'codigo' => 'PT08', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '3008', 'latitud' => -20.5000, 'longitud' => -65.0000],
            ['departamento' => 'PT', 'nombre' => 'Nor Lípez', 'codigo' => 'PT09', 'poblacion' => 11000, 'electores' => 7943, 'codigo_postal' => '3009', 'latitud' => -20.0000, 'longitud' => -67.0000],
            ['departamento' => 'PT', 'nombre' => 'Sur Lípez', 'codigo' => 'PT10', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '3010', 'latitud' => -22.0000, 'longitud' => -67.0000],
            ['departamento' => 'PT', 'nombre' => 'José María Linares', 'codigo' => 'PT11', 'poblacion' => 50000, 'electores' => 36087, 'codigo_postal' => '3011', 'latitud' => -19.0000, 'longitud' => -65.0000],
            ['departamento' => 'PT', 'nombre' => 'Antonio Quijarro', 'codigo' => 'PT12', 'poblacion' => 37000, 'electores' => 26721, 'codigo_postal' => '3012', 'latitud' => -20.0000, 'longitud' => -66.0000],
            ['departamento' => 'PT', 'nombre' => 'General Bernardino Bilbao', 'codigo' => 'PT13', 'poblacion' => 10000, 'electores' => 7216, 'codigo_postal' => '3013', 'latitud' => -18.0000, 'longitud' => -66.0000],
            ['departamento' => 'PT', 'nombre' => 'Daniel Campos', 'codigo' => 'PT14', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '3014', 'latitud' => -20.0000, 'longitud' => -68.0000],
            ['departamento' => 'PT', 'nombre' => 'Modesto Omiste', 'codigo' => 'PT15', 'poblacion' => 37000, 'electores' => 26721, 'codigo_postal' => '3015', 'latitud' => -21.0000, 'longitud' => -65.5000],
            ['departamento' => 'PT', 'nombre' => 'Enrique Baldivieso', 'codigo' => 'PT16', 'poblacion' => 2000, 'electores' => 1443, 'codigo_postal' => '3016', 'latitud' => -21.0000, 'longitud' => -67.0000],

            // Oruro
            ['departamento' => 'OR', 'nombre' => 'Cercado', 'codigo' => 'OR01', 'poblacion' => 264000, 'electores' => 190543, 'codigo_postal' => '4001', 'latitud' => -17.9833, 'longitud' => -67.1500],
            ['departamento' => 'OR', 'nombre' => 'Ladislao Cabrera', 'codigo' => 'OR02', 'poblacion' => 12000, 'electores' => 8654, 'codigo_postal' => '4002', 'latitud' => -19.0000, 'longitud' => -67.0000],
            ['departamento' => 'OR', 'nombre' => 'Carangas', 'codigo' => 'OR03', 'poblacion' => 10000, 'electores' => 7216, 'codigo_postal' => '4003', 'latitud' => -18.5000, 'longitud' => -68.0000],
            ['departamento' => 'OR', 'nombre' => 'Sajama', 'codigo' => 'OR04', 'poblacion' => 9000, 'electores' => 6494, 'codigo_postal' => '4004', 'latitud' => -18.0000, 'longitud' => -68.5000],
            ['departamento' => 'OR', 'nombre' => 'Litoral', 'codigo' => 'OR05', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '4005', 'latitud' => -19.0000, 'longitud' => -68.0000],
            ['departamento' => 'OR', 'nombre' => 'Poopó', 'codigo' => 'OR06', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '4006', 'latitud' => -18.5000, 'longitud' => -66.5000],
            ['departamento' => 'OR', 'nombre' => 'Pantaleón Dalence', 'codigo' => 'OR07', 'poblacion' => 23000, 'electores' => 16598, 'codigo_postal' => '4007', 'latitud' => -18.0000, 'longitud' => -66.0000],
            ['departamento' => 'OR', 'nombre' => 'Eduardo Avaroa', 'codigo' => 'OR08', 'poblacion' => 33000, 'electores' => 23812, 'codigo_postal' => '4008', 'latitud' => -19.0000, 'longitud' => -66.0000],
            ['departamento' => 'OR', 'nombre' => 'Sebastián Pagador', 'codigo' => 'OR09', 'poblacion' => 12000, 'electores' => 8654, 'codigo_postal' => '4009', 'latitud' => -19.0000, 'longitud' => -66.5000],
            ['departamento' => 'OR', 'nombre' => 'Mejillones', 'codigo' => 'OR10', 'poblacion' => 1000, 'electores' => 721, 'codigo_postal' => '4010', 'latitud' => -19.0000, 'longitud' => -68.0000],
            ['departamento' => 'OR', 'nombre' => 'Nor Carangas', 'codigo' => 'OR11', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '4011', 'latitud' => -18.0000, 'longitud' => -68.0000],
            ['departamento' => 'OR', 'nombre' => 'Sur Carangas', 'codigo' => 'OR12', 'poblacion' => 4000, 'electores' => 2886, 'codigo_postal' => '4012', 'latitud' => -18.5000, 'longitud' => -68.0000],
            ['departamento' => 'OR', 'nombre' => 'San Pedro de Totora', 'codigo' => 'OR13', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '4013', 'latitud' => -18.0000, 'longitud' => -68.0000],
            ['departamento' => 'OR', 'nombre' => 'Saucarí', 'codigo' => 'OR14', 'poblacion' => 8000, 'electores' => 5773, 'codigo_postal' => '4014', 'latitud' => -18.0000, 'longitud' => -66.0000],
            ['departamento' => 'OR', 'nombre' => 'Tomás Barrón', 'codigo' => 'OR15', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '4015', 'latitud' => -18.0000, 'longitud' => -68.0000],
            ['departamento' => 'OR', 'nombre' => 'Sud Carangas', 'codigo' => 'OR16', 'poblacion' => 3000, 'electores' => 2164, 'codigo_postal' => '4016', 'latitud' => -18.5000, 'longitud' => -68.0000],

            // Chuquisaca
            ['departamento' => 'CH', 'nombre' => 'Oropeza', 'codigo' => 'CH01', 'poblacion' => 241000, 'electores' => 173987, 'codigo_postal' => '5001', 'latitud' => -19.0500, 'longitud' => -65.2500],
            ['departamento' => 'CH', 'nombre' => 'Azurduy', 'codigo' => 'CH02', 'poblacion' => 23000, 'electores' => 16598, 'codigo_postal' => '5002', 'latitud' => -20.0000, 'longitud' => -64.5000],
            ['departamento' => 'CH', 'nombre' => 'Zudáñez', 'codigo' => 'CH03', 'poblacion' => 39000, 'electores' => 28143, 'codigo_postal' => '5003', 'latitud' => -19.0000, 'longitud' => -64.5000],
            ['departamento' => 'CH', 'nombre' => 'Tomina', 'codigo' => 'CH04', 'poblacion' => 35000, 'electores' => 25234, 'codigo_postal' => '5004', 'latitud' => -19.5000, 'longitud' => -64.0000],
            ['departamento' => 'CH', 'nombre' => 'Hernando Siles', 'codigo' => 'CH05', 'poblacion' => 37000, 'electores' => 26721, 'codigo_postal' => '5005', 'latitud' => -20.0000, 'longitud' => -64.0000],
            ['departamento' => 'CH', 'nombre' => 'Yamparáez', 'codigo' => 'CH06', 'poblacion' => 26000, 'electores' => 18765, 'codigo_postal' => '5006', 'latitud' => -19.0000, 'longitud' => -65.0000],
            ['departamento' => 'CH', 'nombre' => 'Nor Cinti', 'codigo' => 'CH07', 'poblacion' => 64000, 'electores' => 46187, 'codigo_postal' => '5007', 'latitud' => -20.0000, 'longitud' => -65.0000],
            ['departamento' => 'CH', 'nombre' => 'Sud Cinti', 'codigo' => 'CH08', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '5008', 'latitud' => -20.5000, 'longitud' => -65.0000],
            ['departamento' => 'CH', 'nombre' => 'Belisario Boeto', 'codigo' => 'CH09', 'poblacion' => 12000, 'electores' => 8654, 'codigo_postal' => '5009', 'latitud' => -20.0000, 'longitud' => -64.0000],
            ['departamento' => 'CH', 'nombre' => 'Luis Calvo', 'codigo' => 'CH10', 'poblacion' => 19000, 'electores' => 13721, 'codigo_postal' => '5010', 'latitud' => -20.0000, 'longitud' => -63.0000],

            // Tarija
            ['departamento' => 'TJ', 'nombre' => 'Cercado', 'codigo' => 'TJ01', 'poblacion' => 205000, 'electores' => 147876, 'codigo_postal' => '6001', 'latitud' => -21.5333, 'longitud' => -64.7333],
            ['departamento' => 'TJ', 'nombre' => 'Arce', 'codigo' => 'TJ02', 'poblacion' => 28000, 'electores' => 20216, 'codigo_postal' => '6002', 'latitud' => -22.0000, 'longitud' => -64.0000],
            ['departamento' => 'TJ', 'nombre' => 'Gran Chaco', 'codigo' => 'TJ03', 'poblacion' => 42000, 'electores' => 30321, 'codigo_postal' => '6003', 'latitud' => -21.0000, 'longitud' => -63.0000],
            ['departamento' => 'TJ', 'nombre' => 'Avilez', 'codigo' => 'TJ04', 'poblacion' => 11000, 'electores' => 7943, 'codigo_postal' => '6004', 'latitud' => -21.5000, 'longitud' => -64.5000],
            ['departamento' => 'TJ', 'nombre' => 'Méndez', 'codigo' => 'TJ05', 'poblacion' => 27000, 'electores' => 19487, 'codigo_postal' => '6005', 'latitud' => -21.0000, 'longitud' => -64.0000],
            ['departamento' => 'TJ', 'nombre' => 'Burnet O\'Connor', 'codigo' => 'TJ06', 'poblacion' => 40000, 'electores' => 28876, 'codigo_postal' => '6006', 'latitud' => -21.0000, 'longitud' => -63.5000],

            // Beni
            ['departamento' => 'BN', 'nombre' => 'Cercado', 'codigo' => 'BN01', 'poblacion' => 111000, 'electores' => 80143, 'codigo_postal' => '7001', 'latitud' => -14.8333, 'longitud' => -64.9000],
            ['departamento' => 'BN', 'nombre' => 'Vaca Díez', 'codigo' => 'BN02', 'poblacion' => 130000, 'electores' => 93876, 'codigo_postal' => '7002', 'latitud' => -11.0000, 'longitud' => -66.0000],
            ['departamento' => 'BN', 'nombre' => 'José Ballivián', 'codigo' => 'BN03', 'poblacion' => 68000, 'electores' => 49087, 'codigo_postal' => '7003', 'latitud' => -14.0000, 'longitud' => -66.0000],
            ['departamento' => 'BN', 'nombre' => 'Yacuma', 'codigo' => 'BN04', 'poblacion' => 25000, 'electores' => 18043, 'codigo_postal' => '7004', 'latitud' => -13.0000, 'longitud' => -65.0000],
            ['departamento' => 'BN', 'nombre' => 'Moxos', 'codigo' => 'BN05', 'poblacion' => 22000, 'electores' => 15876, 'codigo_postal' => '7005', 'latitud' => -15.0000, 'longitud' => -65.0000],
            ['departamento' => 'BN', 'nombre' => 'Marbán', 'codigo' => 'BN06', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '7006', 'latitud' => -15.0000, 'longitud' => -64.0000],
            ['departamento' => 'BN', 'nombre' => 'Mamoré', 'codigo' => 'BN07', 'poblacion' => 12000, 'electores' => 8654, 'codigo_postal' => '7007', 'latitud' => -13.0000, 'longitud' => -64.0000],
            ['departamento' => 'BN', 'nombre' => 'Iténez', 'codigo' => 'BN08', 'poblacion' => 18000, 'electores' => 12987, 'codigo_postal' => '7008', 'latitud' => -13.0000, 'longitud' => -63.0000],

            // Pando
            ['departamento' => 'PD', 'nombre' => 'Nicolás Suárez', 'codigo' => 'PD01', 'poblacion' => 44000, 'electores' => 31765, 'codigo_postal' => '8001', 'latitud' => -11.0167, 'longitud' => -68.7500],
            ['departamento' => 'PD', 'nombre' => 'Manuripi', 'codigo' => 'PD02', 'poblacion' => 15000, 'electores' => 10824, 'codigo_postal' => '8002', 'latitud' => -11.0000, 'longitud' => -67.0000],
            ['departamento' => 'PD', 'nombre' => 'Madre de Dios', 'codigo' => 'PD03', 'poblacion' => 10000, 'electores' => 7216, 'codigo_postal' => '8003', 'latitud' => -11.0000, 'longitud' => -66.0000],
            ['departamento' => 'PD', 'nombre' => 'Abuná', 'codigo' => 'PD04', 'poblacion' => 4000, 'electores' => 2886, 'codigo_postal' => '8004', 'latitud' => -10.0000, 'longitud' => -66.0000],
            ['departamento' => 'PD', 'nombre' => 'Federico Román', 'codigo' => 'PD05', 'poblacion' => 5000, 'electores' => 3608, 'codigo_postal' => '8005', 'latitud' => -11.0000, 'longitud' => -68.0000],
        ];

        $provinciasData = [];
        foreach ($provincias as $provincia) {
            $provinciasData[] = [
                'departamento_id' => $departamentos[$provincia['departamento']],
                'nombre' => $provincia['nombre'],
                'codigo' => $provincia['codigo'],
                'poblacion_total' => $provincia['poblacion'],
                'numero_electores' => $provincia['electores'],
                'codigo_postal' => $provincia['codigo_postal'],
                'latitud' => $provincia['latitud'],
                'longitud' => $provincia['longitud'],
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('provincias')->insert($provinciasData);
    }
}
