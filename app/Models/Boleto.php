<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boleto extends Model
{
    protected $table = 'boleto';
    protected $primaryKey = 'id_boleto';
    public $timestamps = false;

    protected $fillable = [
        'nro_control',
        'fecha_compra',
        'monto_total',
        'estado',
        'id_viaje'
    ];

    public function viaje()
    {
        return $this->belongsTo(Viaje::class, 'id_viaje', 'id_viaje');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleBoleto::class, 'id_boleto', 'id_boleto');
    }
}