<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
    protected $table = 'viaje';
    protected $primaryKey = 'id_viaje';
    public $timestamps = false;

    protected $fillable = [
        'origen',
        'destino',
        'fecha_partida',
        'hora_salida',
        'fecha_llegada',
        'hora_llegada',
        'placa',
        'estado'
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class, 'placa', 'placa');
    }

    public function boletos()
    {
        return $this->hasMany(Boleto::class, 'id_viaje', 'id_viaje');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleBoleto::class, 'id_viaje', 'id_viaje');
    }
}