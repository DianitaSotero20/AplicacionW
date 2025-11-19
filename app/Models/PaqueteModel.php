<?php

namespace App\Models;

use CodeIgniter\Model;

class PaqueteModel extends Model
{
    protected $table            = 'paquetes';
    protected $primaryKey       = 'id_paquete';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    protected $allowedFields    = [
        'id_salon',
        'nombre_paquete',
        'descripcion',
        'precio',
    ];
}
