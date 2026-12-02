<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleBoleto extends Model
{
    protected $table = 'detalle_boleto';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;

    protected $fillable = [
        'id_boleto',
        'ci_pasajero',
        'id_viaje',
        'id_asiento',
        'monto'
    ];

    public function boleto()
    {
        return $this->belongsTo(Boleto::class, 'id_boleto', 'id_boleto');
    }

    public function pasajero()
    {
        return $this->belongsTo(Pasajero::class, 'ci_pasajero', 'ci_pasajero');
    }

    public function viaje()
    {
        return $this->belongsTo(Viaje::class, 'id_viaje', 'id_viaje');
    }

    public function asiento()
    {
        return $this->belongsTo(Asiento::class, 'id_asiento', 'id_asiento');
    }
}