<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MesaSufragio extends Model
{
    use HasFactory;

    protected $fillable = [
        'recinto_id',
        'numero_mesa',
        'cantidad_electores',
        'presidente_nombre',
        'secretario_nombre',
        'activa'
    ];

    protected $casts = [
        'activa' => 'boolean'
    ];

    /**
     * Relación con recinto
     */
    public function recinto()
    {
        return $this->belongsTo(Recinto::class);
    }

    /**
     * Relación con circunscripción (a través de recinto)
     */
    public function circunscripcion()
    {
        return $this->hasOneThrough(Circunscripcion::class, Recinto::class, 'id', 'id', 'recinto_id', 'circunscripcion_id');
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
     * Relación con usuarios asignados a esta mesa
     */
    public function usuarios()
    {
        return $this->hasMany(User::class, 'mesa_id');
    }

    /**
     * Relación con actas de esta mesa
     */
    public function actas()
    {
        return $this->hasMany(Acta::class, 'mesa_number', 'numero_mesa');
    }
}
