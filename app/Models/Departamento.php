<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'codigo',
        'poblacion_total',
        'numero_electores',
        'codigo_postal',
        'latitud',
        'longitud',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'latitud' => 'decimal:6',
        'longitud' => 'decimal:6'
    ];

    /**
     * Relación con provincias
     */
    public function provincias()
    {
        return $this->hasMany(Provincia::class);
    }

    /**
     * Relación con municipios (a través de provincias)
     */
    public function municipios()
    {
        return $this->hasManyThrough(Municipio::class, Provincia::class);
    }

    /**
     * Relación con circunscripciones (a través de municipios)
     */
    public function circunscripciones()
    {
        return $this->hasManyThrough(Circunscripcion::class, Municipio::class, 'provincia_id', 'municipio_id', 'id', 'id');
    }

    /**
     * Relación con recintos (a través de circunscripciones)
     */
    public function recintos()
    {
        return $this->hasManyThrough(Recinto::class, Circunscripcion::class, 'municipio_id', 'circunscripcion_id', 'id', 'id');
    }

    /**
     * Relación con mesas de sufragio (a través de recintos)
     */
    public function mesasSufragio()
    {
        return $this->hasManyThrough(MesaSufragio::class, Recinto::class, 'circunscripcion_id', 'recinto_id', 'id', 'id');
    }

    /**
     * Obtener el total de votos del departamento
     */
    public function getTotalVotosAttribute()
    {
        return $this->mesasSufragio()->sum('cantidad_electores');
    }
}
