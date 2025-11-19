<?php

namespace App\Models;

use CodeIgniter\Model;

class SalonModel extends Model
{
    protected $table      = 'salones';
    protected $primaryKey = 'id_salon';

    protected $allowedFields = [
        'id_dueno',
        'nombre',
        'descripcion',
        'capacidad_minima',
        'capacidad_maxima',
        'direccion',
        'colonia',
        'ciudad',
        'estado_provincia',
        'latitud',
        'longitud',
        'imagen_url',
        'precio_basico',
        'precio_estandar',
        'precio_premium',
        'estado_activo',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
