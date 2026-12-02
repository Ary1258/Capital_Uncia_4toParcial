<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asiento extends Model
{
    protected $table = 'asiento';
    protected $primaryKey = 'id_asiento';
    public $timestamps = false;

    protected $fillable = [
        'nro_asiento',
        'piso',
        'ubicacion',
        'placa'
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class, 'placa', 'placa');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleBoleto::class, 'id_asiento', 'id_asiento');
    }
}