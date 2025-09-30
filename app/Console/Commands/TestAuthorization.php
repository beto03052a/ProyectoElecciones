<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class TestAuthorization extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:authorization {--base-url=http://localhost:8000}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Probar el sistema de autorización y middlewares';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $baseUrl = $this->option('base-url');
        $this->info("🧪 Probando sistema de autorización en: {$baseUrl}");

        // 1. Probar acceso sin autenticación
        $this->info('1. 🔒 Probando acceso sin autenticación...');
        $response = Http::get("{$baseUrl}/api/users");
        
        if ($response->status() === 401) {
            $this->info('✅ Correctamente bloqueado sin autenticación');
        } else {
            $this->error('❌ Error: Debería requerir autenticación');
        }

        // 2. Login como usuario normal
        $this->info('2. 👤 Login como usuario normal...');
        $userLogin = Http::post("{$baseUrl}/api/login", [
            'username' => 'jperez',
            'password' => 'user123'
        ]);

        if (!$userLogin->successful()) {
            $this->error('❌ Error en login de usuario: ' . $userLogin->body());
            return;
        }

        $userToken = $userLogin->json()['data']['token'];
        $this->info('✅ Login de usuario exitoso');

        // 3. Intentar acceder a gestión de usuarios como usuario normal
        $this->info('3. 🚫 Probando acceso a gestión de usuarios como usuario normal...');
        $userAccessResponse = Http::withToken($userToken)->get("{$baseUrl}/api/users");
        
        if ($userAccessResponse->status() === 403) {
            $this->info('✅ Correctamente bloqueado - usuario normal no puede gestionar usuarios');
        } else {
            $this->error('❌ Error: Usuario normal no debería poder gestionar usuarios');
        }

        // 4. Intentar acceder a elecciones como usuario normal
        $this->info('4. 🚫 Probando acceso a elecciones como usuario normal...');
        $electionsAccessResponse = Http::withToken($userToken)->get("{$baseUrl}/api/elections");
        
        if ($electionsAccessResponse->status() === 403) {
            $this->info('✅ Correctamente bloqueado - usuario normal no puede gestionar elecciones');
        } else {
            $this->error('❌ Error: Usuario normal no debería poder gestionar elecciones');
        }

        // 5. Login como admin
        $this->info('5. 👑 Login como administrador...');
        $adminLogin = Http::post("{$baseUrl}/api/login", [
            'username' => 'admin',
            'password' => 'admin123'
        ]);

        if (!$adminLogin->successful()) {
            $this->error('❌ Error en login de admin: ' . $adminLogin->body());
            return;
        }

        $adminToken = $adminLogin->json()['data']['token'];
        $this->info('✅ Login de administrador exitoso');

        // 6. Acceder a gestión de usuarios como admin
        $this->info('6. ✅ Probando acceso a gestión de usuarios como admin...');
        $adminUsersResponse = Http::withToken($adminToken)->get("{$baseUrl}/api/users");
        
        if ($adminUsersResponse->successful()) {
            $this->info('✅ Admin puede acceder a gestión de usuarios');
        } else {
            $this->error('❌ Error: Admin debería poder gestionar usuarios');
        }

        // 7. Acceder a elecciones como admin
        $this->info('7. ✅ Probando acceso a elecciones como admin...');
        $adminElectionsResponse = Http::withToken($adminToken)->get("{$baseUrl}/api/elections");
        
        if ($adminElectionsResponse->successful()) {
            $this->info('✅ Admin puede acceder a gestión de elecciones');
        } else {
            $this->error('❌ Error: Admin debería poder gestionar elecciones');
        }

        // 8. Login como presidente TSE
        $this->info('8. 🏛️ Login como presidente TSE...');
        $tseLogin = Http::post("{$baseUrl}/api/login", [
            'username' => 'presidente_tse',
            'password' => 'tse123'
        ]);

        if (!$tseLogin->successful()) {
            $this->error('❌ Error en login de presidente TSE: ' . $tseLogin->body());
            return;
        }

        $tseToken = $tseLogin->json()['data']['token'];
        $this->info('✅ Login de presidente TSE exitoso');

        // 9. Acceder a gestión de usuarios como presidente TSE
        $this->info('9. ✅ Probando acceso a gestión de usuarios como presidente TSE...');
        $tseUsersResponse = Http::withToken($tseToken)->get("{$baseUrl}/api/users");
        
        if ($tseUsersResponse->successful()) {
            $this->info('✅ Presidente TSE puede acceder a gestión de usuarios');
        } else {
            $this->error('❌ Error: Presidente TSE debería poder gestionar usuarios');
        }

        // 10. Probar acceso a datos geográficos (todos los usuarios autenticados)
        $this->info('10. 🗺️ Probando acceso a datos geográficos...');
        $geoResponse = Http::withToken($userToken)->get("{$baseUrl}/api/departamentos");
        
        if ($geoResponse->successful()) {
            $this->info('✅ Usuarios autenticados pueden acceder a datos geográficos');
        } else {
            $this->error('❌ Error: Usuarios autenticados deberían poder acceder a datos geográficos');
        }

        // 11. Probar acceso a dashboard (todos los usuarios autenticados)
        $this->info('11. 📊 Probando acceso a dashboard...');
        $dashboardResponse = Http::withToken($userToken)->get("{$baseUrl}/api/dashboard");
        
        if ($dashboardResponse->successful()) {
            $this->info('✅ Usuarios autenticados pueden acceder al dashboard');
        } else {
            $this->error('❌ Error: Usuarios autenticados deberían poder acceder al dashboard');
        }

        $this->info('🎉 Pruebas de autorización completadas');
        $this->info('📋 Resumen de permisos:');
        $this->line('   - Usuario normal: Solo dashboard, actas propias, datos geográficos');
        $this->line('   - Presidente TSE: + gestión de usuarios, elecciones, candidatos');
        $this->line('   - Admin: Acceso completo al sistema');
    }
}
