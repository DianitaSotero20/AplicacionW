<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table      = 'usuarios';
    protected $primaryKey = 'id_usuario';

    protected $allowedFields = [
        'nombre',
        'correo_electronico',
        'contrasena',
        'telefono',
        'estado',
        'tipo_usuario',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
