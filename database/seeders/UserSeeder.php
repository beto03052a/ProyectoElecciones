<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\MesaSufragio;
use App\Models\Circunscripcion;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuarios de prueba
        $users = [
            [
                'name' => 'Administrador Sistema',
                'username' => 'admin',
                'password' => 'admin123',
                'rol' => 'admin',
                'cargo' => 'Administrador del Sistema',
                'activo' => true,
            ],
            [
                'name' => 'Presidente TSE',
                'username' => 'presidente_tse',
                'password' => 'tse123',
                'rol' => 'presidente_tse',
                'cargo' => 'Presidente del Tribunal Supremo Electoral',
                'activo' => true,
            ],
            [
                'name' => 'Juan Pérez',
                'username' => 'jperez',
                'password' => 'user123',
                'rol' => 'user',
                'cargo' => 'Presidente de Mesa',
                'activo' => true,
            ],
            [
                'name' => 'María González',
                'username' => 'mgonzalez',
                'password' => 'user123',
                'rol' => 'user',
                'cargo' => 'Secretario de Mesa',
                'activo' => true,
            ],
            [
                'name' => 'Carlos Rodríguez',
                'username' => 'crodriguez',
                'password' => 'user123',
                'rol' => 'user',
                'cargo' => 'Presidente de Mesa',
                'activo' => true,
            ],
            [
                'name' => 'Ana Martínez',
                'username' => 'amartinez',
                'password' => 'user123',
                'rol' => 'user',
                'cargo' => 'Secretario de Mesa',
                'activo' => true,
            ],
            [
                'name' => 'Luis Fernández',
                'username' => 'lfernandez',
                'password' => 'user123',
                'rol' => 'user',
                'cargo' => 'Presidente de Mesa',
                'activo' => true,
            ],
            [
                'name' => 'Carmen López',
                'username' => 'clopez',
                'password' => 'user123',
                'rol' => 'user',
                'cargo' => 'Secretario de Mesa',
                'activo' => true,
            ],
            [
                'name' => 'Roberto Silva',
                'username' => 'rsilva',
                'password' => 'user123',
                'rol' => 'user',
                'cargo' => 'Presidente de Mesa',
                'activo' => true,
            ],
            [
                'name' => 'Elena Vargas',
                'username' => 'evargas',
                'password' => 'user123',
                'rol' => 'user',
                'cargo' => 'Secretario de Mesa',
                'activo' => true,
            ],
        ];

        // Obtener algunas mesas y circunscripciones para asignar
        $mesas = MesaSufragio::where('activa', true)->take(10)->get();
        $circunscripciones = Circunscripcion::where('activo', true)->take(10)->get();

        foreach ($users as $index => $userData) {
            // Asignar mesa solo a usuarios normales (no admin ni presidente_tse)
            if ($userData['rol'] === 'user' && isset($mesas[$index - 2])) {
                $userData['mesa_id'] = $mesas[$index - 2]->id;
            }

            // Asignar circunscripción solo a usuarios normales
            if ($userData['rol'] === 'user' && isset($circunscripciones[$index - 2])) {
                $userData['circunscripcion_id'] = $circunscripciones[$index - 2]->id;
            }

            User::create($userData);
        }

        // Crear usuarios adicionales para mesas
        $mesasRestantes = MesaSufragio::where('activa', true)->skip(10)->take(20)->get();
        $circunscripcionesRestantes = Circunscripcion::where('activo', true)->skip(10)->take(20)->get();

        for ($i = 0; $i < min(20, $mesasRestantes->count()); $i++) {
            User::create([
                'name' => 'Usuario Mesa ' . ($i + 11),
                'username' => 'usuario' . ($i + 11),
                'password' => 'user123',
                'rol' => 'user',
                'cargo' => 'Presidente de Mesa',
                'mesa_id' => $mesasRestantes[$i]->id,
                'circunscripcion_id' => $circunscripcionesRestantes[$i]->id ?? null,
                'activo' => true,
            ]);
        }
    }
}