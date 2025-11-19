<?php

namespace App\Models;

use CodeIgniter\Model;

class DisponibilidadModel extends Model
{
    protected $table      = 'v_disponibilidad_calendario'; // vista
    protected $primaryKey = 'fecha'; // no importa mucho, solo lectura

    protected $allowedFields = [];
    protected $returnType = 'array';
}
