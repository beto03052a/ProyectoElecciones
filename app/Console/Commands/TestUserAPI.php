<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class TestUserAPI extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:user-api {--base-url=http://localhost:8000}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Probar la API de gestión de usuarios';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $baseUrl = $this->option('base-url');
        $this->info("🧪 Probando API de usuarios en: {$baseUrl}");

        // 1. Login como admin
        $this->info('1. 🔐 Haciendo login como admin...');
        $loginResponse = Http::post("{$baseUrl}/api/login", [
            'username' => 'admin',
            'password' => 'admin123'
        ]);

        if (!$loginResponse->successful()) {
            $this->error('❌ Error en login: ' . $loginResponse->body());
            return;
        }

        $loginData = $loginResponse->json();
        $token = $loginData['data']['token'];
        $this->info('✅ Login exitoso');

        // 2. Obtener lista de usuarios
        $this->info('2. 📋 Obteniendo lista de usuarios...');
        $usersResponse = Http::withToken($token)->get("{$baseUrl}/api/users");
        
        if ($usersResponse->successful()) {
            $users = $usersResponse->json();
            $this->info("✅ Se obtuvieron {$users['data']['total']} usuarios");
        } else {
            $this->error('❌ Error obteniendo usuarios: ' . $usersResponse->body());
        }

        // 3. Obtener estadísticas
        $this->info('3. 📊 Obteniendo estadísticas...');
        $statsResponse = Http::withToken($token)->get("{$baseUrl}/api/users-stats");
        
        if ($statsResponse->successful()) {
            $stats = $statsResponse->json();
            $this->info('✅ Estadísticas obtenidas:');
            $this->line("   - Total: {$stats['data']['total']}");
            $this->line("   - Activos: {$stats['data']['activos']}");
            $this->line("   - Inactivos: {$stats['data']['inactivos']}");
            foreach ($stats['data']['por_rol'] as $rol => $count) {
                $this->line("   - {$rol}: {$count}");
            }
        } else {
            $this->error('❌ Error obteniendo estadísticas: ' . $statsResponse->body());
        }

        // 4. Obtener opciones
        $this->info('4. ⚙️ Obteniendo opciones...');
        $optionsResponse = Http::withToken($token)->get("{$baseUrl}/api/users-options");
        
        if ($optionsResponse->successful()) {
            $options = $optionsResponse->json();
            $this->info('✅ Opciones obtenidas:');
            $this->line("   - Roles: " . count($options['data']['roles']));
            $this->line("   - Mesas: " . count($options['data']['mesas']));
            $this->line("   - Circunscripciones: " . count($options['data']['circunscripciones']));
        } else {
            $this->error('❌ Error obteniendo opciones: ' . $optionsResponse->body());
        }

        // 5. Crear usuario de prueba
        $this->info('5. ➕ Creando usuario de prueba...');
        $createResponse = Http::withToken($token)->post("{$baseUrl}/api/users", [
            'name' => 'Usuario Prueba API',
            'username' => 'prueba_api',
            'password' => 'prueba123',
            'rol' => 'user',
            'cargo' => 'Presidente de Mesa',
            'activo' => true
        ]);

        if ($createResponse->successful()) {
            $newUser = $createResponse->json();
            $this->info("✅ Usuario creado con ID: {$newUser['data']['id']}");
            
            // 6. Actualizar usuario
            $this->info('6. ✏️ Actualizando usuario...');
            $updateResponse = Http::withToken($token)->put("{$baseUrl}/api/users/{$newUser['data']['id']}", [
                'name' => 'Usuario Prueba API Actualizado',
                'username' => 'prueba_api',
                'rol' => 'user',
                'cargo' => 'Secretario de Mesa',
                'activo' => true
            ]);

            if ($updateResponse->successful()) {
                $this->info('✅ Usuario actualizado');
            } else {
                $this->error('❌ Error actualizando usuario: ' . $updateResponse->body());
            }

            // 7. Eliminar usuario
            $this->info('7. 🗑️ Eliminando usuario...');
            $deleteResponse = Http::withToken($token)->delete("{$baseUrl}/api/users/{$newUser['data']['id']}");

            if ($deleteResponse->successful()) {
                $this->info('✅ Usuario eliminado');
            } else {
                $this->error('❌ Error eliminando usuario: ' . $deleteResponse->body());
            }
        } else {
            $this->error('❌ Error creando usuario: ' . $createResponse->body());
        }

        // 8. Logout
        $this->info('8. 🚪 Haciendo logout...');
        $logoutResponse = Http::withToken($token)->post("{$baseUrl}/api/logout");
        
        if ($logoutResponse->successful()) {
            $this->info('✅ Logout exitoso');
        } else {
            $this->error('❌ Error en logout: ' . $logoutResponse->body());
        }

        $this->info('🎉 Pruebas de API completadas');
    }
}
