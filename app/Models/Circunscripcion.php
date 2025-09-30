<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Circunscripcion extends Model
{
    use HasFactory;

    protected $fillable = [
        'municipio_id',
        'nombre',
        'codigo',
        'numero_electores',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    /**
     * Relación con municipio
     */
    public function municipio()
    {
        return $this->belongsTo(Municipio::class);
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
     * Relación con recintos
     */
    public function recintos()
    {
        return $this->hasMany(Recinto::class);
    }

    /**
     * Relación con mesas de sufragio (a través de recintos)
     */
    public function mesasSufragio()
    {
        return $this->hasManyThrough(MesaSufragio::class, Recinto::class);
    }
}
