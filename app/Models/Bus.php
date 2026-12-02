<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $table = 'bus';
    protected $primaryKey = 'placa';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'placa',
        'propietario',
        'tipo_bus',
        'capacidad',
        'id_empresa'
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
    }

    public function asientos()
    {
        return $this->hasMany(Asiento::class, 'placa', 'placa');
    }

    public function viajes()
    {
        return $this->hasMany(Viaje::class, 'placa', 'placa');
    }
}