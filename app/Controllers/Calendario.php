<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Config\Database;
use DateTime;

class Calendario extends BaseController
{
    public function index()
    {
        $session = session();

        // Ajusta al nombre de tu variable de sesión
        $idDueno = $session->get('id_usuario');

        if (!$idDueno) {
            return redirect()->to(base_url('login'));
        }

        $db = Database::connect();

        // 1) SALONES DEL DUEÑO
        $salones = $db->table('salones')
            ->where('id_dueno', $idDueno)
            ->where('deleted_at', null)
            ->orderBy('nombre', 'ASC')
            ->get()
            ->getResultArray();

        // Si no hay salones, mostramos calendario vacío
        if (empty($salones)) {
            $data = [
                'salones'             => [],
                'idSalonSeleccionado' => null,
                'mes'                 => (int) date('n'),
                'ano'                 => (int) date('Y'),
                'prevMes'             => null,
                'prevAno'             => null,
                'nextMes'             => null,
                'nextAno'             => null,
                'disponibilidad'      => [],
                'reservasPorFecha'    => [],
            ];

            echo view('layout/header');
            echo view('layout/sidebar');
            echo view('calendario/index', $data);
            echo view('layout/footer');
            return;
        }

        // 2) SALÓN, MES Y AÑO
        // Salón seleccionado (por GET o el primero)
        $idSalon = (int) ($this->request->getGet('id_salon') ?? $salones[0]['id_salon']);

        // Mes y año (por GET o actuales)
        $mes = (int) ($this->request->getGet('mes') ?? date('n'));
        $ano = (int) ($this->request->getGet('ano') ?? date('Y'));

        if ($mes < 1 || $mes > 12) {
            $mes = (int) date('n');
        }

        // Calcular mes anterior y siguiente
        $current = new DateTime(sprintf('%04d-%02d-01', $ano, $mes));
        $prev    = (clone $current)->modify('-1 month');
        $next    = (clone $current)->modify('+1 month');

        $prevMes = (int) $prev->format('n');
        $prevAno = (int) $prev->format('Y');
        $nextMes = (int) $next->format('n');
        $nextAno = (int) $next->format('Y');

        // Rango del mes
        $primerDia = sprintf('%04d-%02d-01', $ano, $mes);
        $ultimoDia = date('Y-m-t', strtotime($primerDia));

        // 3) DISPONIBILIDAD DEL SALÓN
        $rowsDisp = $db->table('disponibilidad_salon')
            ->select('fecha, estado')
            ->where('id_salon', $idSalon)
            ->where('fecha >=', $primerDia)
            ->where('fecha <=', $ultimoDia)
            ->where('deleted_at', null)   
            ->orderBy('fecha', 'ASC')
            ->get()
            ->getResultArray();

        $disponibilidad = [];
        foreach ($rowsDisp as $row) {
            $fecha  = $row['fecha'];
            $estado = strtolower(trim($row['estado']));  
            $disponibilidad[$fecha] = $estado;
        }

        // 4) RESERVAS (QUIÉN OCUPA)
        // Leemos las solicitudes CONFIRMADAS para ese salón y mes
        $rowsReservas = $db->table('solicitudes s')
            ->select('
                s.fecha_evento,
                s.hora_inicio,
                s.hora_fin,
                u.nombre AS usuario_nombre,
                s.tipo_evento,
                s.numero_invitados
            ')
            ->join('usuarios u', 'u.id_usuario = s.id_usuario')
            ->where('s.id_salon', $idSalon)
            ->where('s.fecha_evento >=', $primerDia)
            ->where('s.fecha_evento <=', $ultimoDia)
            ->where('s.estado', 'confirmada')
            ->where('s.deleted_at', null)
            ->orderBy('s.fecha_evento', 'ASC')
            ->orderBy('s.hora_inicio', 'ASC')
            ->get()
            ->getResultArray();

        // Agrupamos por fecha: [ 'YYYY-MM-DD' => [ {reserva1}, {reserva2}, ... ] ]
        $reservasPorFecha = [];
        foreach ($rowsReservas as $r) {
            $f = $r['fecha_evento'];
            if (!isset($reservasPorFecha[$f])) {
                $reservasPorFecha[$f] = [];
            }
            $reservasPorFecha[$f][] = $r;
        }

        // 5) ARMAR DATA PARA LA VISTA
        $data = [
            'salones'             => $salones,
            'idSalonSeleccionado' => $idSalon,
            'mes'                 => $mes,
            'ano'                 => $ano,
            'prevMes'             => $prevMes,
            'prevAno'             => $prevAno,
            'nextMes'             => $nextMes,
            'nextAno'             => $nextAno,
            'disponibilidad'      => $disponibilidad,   // para pintar verde/rojo
            'reservasPorFecha'    => $reservasPorFecha, // para mostrar quién ocupa
        ];

        // Layout completo
        echo view('layout/header');
        echo view('layout/sidebar');
        echo view('calendario/index', $data);
        echo view('layout/footer');
    }
}
