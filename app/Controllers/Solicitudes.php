<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SolicitudModel;

class Solicitudes extends BaseController
{
    protected $solicitudModel;

    public function __construct()
    {
        helper(['url']);
        if (!session()->get('isLoggedIn')) {
            header('Location: ' . base_url('login'));
            exit;
        }

        $this->solicitudModel = new SolicitudModel();
    }

    public function index()
    {
        $idDueno = session()->get('id_usuario');
        $db      = db_connect();

        // Filtros por GET
        $estado = $this->request->getGet('estado'); // pendiente, confirmada, cancelada, '' o null
        $orden  = $this->request->getGet('orden');  // reciente, antiguo

        // Base query
        $sql = "
            SELECT v.*
            FROM v_mis_solicitudes v
            INNER JOIN salones s ON v.id_salon = s.id_salon
            WHERE s.id_dueno = ?
        ";

        $params = [$idDueno];

        // Filtro por estado si viene y es válido
        $estadosValidos = ['pendiente', 'confirmada', 'cancelada'];
        if ($estado && in_array($estado, $estadosValidos)) {
            $sql     .= " AND v.estado = ? ";
            $params[] = $estado;
        }

        // Orden
        if ($orden === 'antiguo') {
            $sql .= " ORDER BY v.fecha_evento ASC, v.hora_inicio ASC";
        } else {
            // por defecto: más recientes primero
            $sql .= " ORDER BY v.fecha_evento DESC, v.hora_inicio DESC";
            $orden = 'reciente';
        }

        $solicitudes = $db->query($sql, $params)->getResultArray();

        $data = [
            'titulo'      => 'Solicitudes de cotización',
            'solicitudes' => $solicitudes,
            'estado'      => $estado,
            'orden'       => $orden,
        ];

        return view('layout/header', $data)
            . view('layout/sidebar')
            . view('solicitudes/index', $data)
            . view('layout/footer');
    }

    public function detalle($id)
    {
        $db = db_connect();
        $sql = "SELECT * FROM v_solicitud_servicios_detalle WHERE id_solicitud = ?";
        $detalle = $db->query($sql, [$id])->getRowArray();

        if (!$detalle) {
            return redirect()->to('/solicitudes')->with('error', 'Solicitud no encontrada');
        }

        $data = [
            'titulo'  => 'Detalle de solicitud',
            'detalle' => $detalle
        ];

        return view('layout/header', $data)
            . view('layout/sidebar')
            . view('solicitudes/detalle', $data)
            . view('layout/footer');
    }

    public function cambiarEstado($id, $estado)
    {
        // estados válidos: pendiente, confirmada, cancelada
        if (!in_array($estado, ['pendiente', 'confirmada', 'cancelada'])) {
            return redirect()->to('/solicitudes')->with('error', 'Estado inválido');
        }

        $db = db_connect();
        // Usa tu SP sp_actualizar_estado_solicitud para manejar la disponibilidad del salón
        $db->query("CALL sp_actualizar_estado_solicitud(?, ?)", [$id, $estado]);

        return redirect()->to('/solicitudes')->with('msg', 'Estado actualizado');
    }
}
