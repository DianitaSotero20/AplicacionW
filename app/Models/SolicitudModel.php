<?php

namespace App\Models;

use CodeIgniter\Model;

class SolicitudModel extends Model
{
    protected $table      = 'solicitudes';
    protected $primaryKey = 'id_solicitud';

    protected $allowedFields = [
        'id_usuario',
        'id_salon',
        'fecha_evento',
        'hora_inicio',
        'hora_fin',
        'tipo_evento',
        'numero_invitados',
        'id_paquete',
        'precio_total',
        'estado',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
