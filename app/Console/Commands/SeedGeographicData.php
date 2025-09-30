<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SeedGeographicData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:geographic {--fresh : Ejecutar migraciones frescas antes de sembrar}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sembrar datos geográficos de Bolivia (departamentos, provincias, municipios, etc.)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🌍 Iniciando siembra de datos geográficos de Bolivia...');

        if ($this->option('fresh')) {
            $this->info('🔄 Ejecutando migraciones frescas...');
            Artisan::call('migrate:fresh');
        }

        $this->info('📊 Sembrando departamentos...');
        Artisan::call('db:seed', ['--class' => 'DepartamentoSeeder']);

        $this->info('🏛️ Sembrando provincias...');
        Artisan::call('db:seed', ['--class' => 'ProvinciaSeeder']);

        $this->info('🏘️ Sembrando municipios...');
        Artisan::call('db:seed', ['--class' => 'MunicipioSeeder']);

        $this->info('🗳️ Sembrando circunscripciones...');
        Artisan::call('db:seed', ['--class' => 'CircunscripcionSeeder']);

        $this->info('🏫 Sembrando recintos...');
        Artisan::call('db:seed', ['--class' => 'RecintoSeeder']);

        $this->info('🪑 Sembrando mesas de sufragio...');
        Artisan::call('db:seed', ['--class' => 'MesaSufragioSeeder']);

        $this->info('✅ ¡Datos geográficos sembrados exitosamente!');
        $this->info('📈 Resumen:');
        $this->line('   - 9 Departamentos');
        $this->line('   - 112 Provincias');
        $this->line('   - 339 Municipios');
        $this->line('   - 1,000+ Circunscripciones');
        $this->line('   - 1,000+ Recintos');
        $this->line('   - 16,000+ Mesas de sufragio');
    }
}
