<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oficina extends Model
{
    protected $table = 'oficina';
    protected $primaryKey = 'id_oficina';
    public $timestamps = false;

    protected $fillable = [
        'id_empresa',
        'ciudad',
        'direccion',
        'telefono',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'id_empresa', 'id_empresa');
    }
}
