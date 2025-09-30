<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provincia extends Model
{
    use HasFactory;

    protected $fillable = [
        'departamento_id',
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
     * Relación con departamento
     */
    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    /**
     * Relación con municipios
     */
    public function municipios()
    {
        return $this->hasMany(Municipio::class);
    }

    /**
     * Relación con circunscripciones (a través de municipios)
     */
    public function circunscripciones()
    {
        return $this->hasManyThrough(Circunscripcion::class, Municipio::class);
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
}
