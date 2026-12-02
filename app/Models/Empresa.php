<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresa';
    protected $primaryKey = 'id_empresa';
    public $timestamps = false;

    protected $fillable = [
        'nombre_empresa',
        'oficina',
        'telefono'
    ];

    public function buses()
    {
        return $this->hasMany(Bus::class, 'id_empresa', 'id_empresa');
    }
}