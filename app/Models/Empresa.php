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
        'telefono'
    ];

    public function buses()
    {
        return $this->hasMany(Bus::class, 'id_empresa', 'id_empresa');
    }

    public function oficinas()
    {
        return $this->hasMany(Oficina::class, 'id_empresa', 'id_empresa');
    }
}