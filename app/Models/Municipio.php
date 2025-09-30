<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    use HasFactory;

    protected $fillable = [
        'provincia_id',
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
     * Relación con provincia
     */
    public function provincia()
    {
        return $this->belongsTo(Provincia::class);
    }

    /**
     * Relación con departamento (a través de provincia)
     */
    public function departamento()
    {
        return $this->hasOneThrough(Departamento::class, Provincia::class, 'id', 'id', 'provincia_id', 'departamento_id');
    }

    /**
     * Relación con circunscripciones
     */
    public function circunscripciones()
    {
        return $this->hasMany(Circunscripcion::class);
    }

    /**
     * Relación con recintos (a través de circunscripciones)
     */
    public function recintos()
    {
        return $this->hasManyThrough(Recinto::class, Circunscripcion::class);
    }

    /**
     * Relación con mesas de sufragio (a través de recintos)
     */
    public function mesasSufragio()
    {
        return $this->hasManyThrough(MesaSufragio::class, Recinto::class, 'circunscripcion_id', 'recinto_id', 'id', 'id');
    }
}
