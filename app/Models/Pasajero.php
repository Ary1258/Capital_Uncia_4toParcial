<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasajero extends Model
{
    protected $table = 'pasajero';
    protected $primaryKey = 'ci_pasajero';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ci_pasajero',
        'nombres',
        'apellidos',
        'edad',
        'telefono',
        'genero',
        'procedencia'
    ];

    public function detalles()
    {
        return $this->hasMany(DetalleBoleto::class, 'ci_pasajero', 'ci_pasajero');
    }
}