<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recinto extends Model
{
    use HasFactory;

    protected $fillable = [
        'circunscripcion_id',
        'nombre',
        'direccion',
        'codigo',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    /**
     * Relación con circunscripción
     */
    public function circunscripcion()
    {
        return $this->belongsTo(Circunscripcion::class);
    }

    /**
     * Relación con municipio (a través de circunscripción)
     */
    public function municipio()
    {
        return $this->hasOneThrough(Municipio::class, Circunscripcion::class, 'id', 'id', 'circunscripcion_id', 'municipio_id');
    }

    /**
     * Relación con provincia (a través de municipio)
     */
    public function provincia()
    {
        return $this->hasOneThrough(Provincia::class, Municipio::class, 'id', 'id', 'municipio_id', 'provincia_id');
    }

    /**
     * Relación con departamento (a través de provincia)
     */
    public function departamento()
    {
        return $this->hasOneThrough(Departamento::class, Provincia::class, 'id', 'id', 'provincia_id', 'departamento_id');
    }

    /**
     * Relación con mesas de sufragio
     */
    public function mesasSufragio()
    {
        return $this->hasMany(MesaSufragio::class);
    }
}
