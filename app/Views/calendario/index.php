<?php
// Meses en español
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
];

$nombreMes = $meses[$mes] ?? $mes;

// Datos base del calendario
$firstDay     = new DateTime(sprintf('%04d-%02d-01', $ano, $mes));
$daysInMonth  = (int)$firstDay->format('t');   // días del mes
$startWeekday = (int)$firstDay->format('N');   // 1 (lunes) - 7 (domingo)

// Aseguramos que los arreglos existan
$reservasPorFecha = $reservasPorFecha ?? [];
$disponibilidad   = $disponibilidad ?? [];
?>

<style>
    /* ========== ESTILO GENERAL IGUAL A SALONES ========== */
    .header-section {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        padding: 2rem;
        border-radius: 20px;
        border: 1px solid rgba(102, 126, 234, 0.2);
        margin-bottom: 1.5rem;
    }
    .header-title {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }
    .header-subtitle {
        color: #6b7280;
        font-size: 0.95rem;
        margin: 0;
    }

    /* =============================== */
    /*   BARRA SUPERIOR MORADA (TOP)   */
    /* =============================== */
    .calendar-topbar {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: #fff;
        padding: 10px 18px;
        border-radius: 14px;
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
        margin-bottom: 14px;
        max-width: 1100px;
        margin-left: auto;
        margin-right: auto;
    }

    .calendar-topbar-inner {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        max-width: 1050px;
        margin: auto;
    }

    .calendar-topbar-left {
        justify-self: start;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .calendar-topbar-center {
        justify-self: center;
        text-align: center;
    }

    .calendar-topbar-right {
        justify-self: end;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .calendar-topbar a.btn {
        border-radius: 999px;
        border: none;
        padding: 0.45rem 1.2rem;
        font-size: .9rem;
        font-weight: 600;
    }

    .calendar-current-month {
        font-weight: 700;
        font-size: 1.05rem;
        padding: 6px 16px;
        border-radius: 999px;
        background-color: rgba(15, 23, 42, 0.15);
        letter-spacing: .02em;
    }

    .calendar-topbar-right label {
        font-size: .9rem;
        margin: 0;
    }

    .calendar-topbar-right select {
        border-radius: 999px;
        border: none;
        padding: 6px 14px;
        background-color: rgba(255, 255, 255, 0.2);
        color: #f9fafb;
        box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.65);
    }

    .calendar-topbar-right select:focus {
        outline: none;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.9);
    }

    .calendar-topbar-right select option {
        color: #000 !important;
        background-color: #fff !important;
    }

    /* =============================== */
    /*      CONTENEDOR CALENDARIO      */
    /* =============================== */

    .calendar-shell {
        padding: 0 0 24px 0;
    }

    .calendar-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 16px 20px 26px 20px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.05);
        max-width: 1100px;
        margin: auto;
    }

    .calendar-weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
        font-size: .72rem;
        font-weight: 600;
        color: #6b7280;
        padding-inline: 4px;
        margin-bottom: 4px;
        text-align: center;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
    }

    .calendar-cell {
        min-height: 72px;
        font-size: .8rem;
    }

    .calendar-day {
        width: 100%;
        height: 100%;
        border-radius: 10px;
        padding: 5px 6px;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        border: 1px solid #e5e7eb;
        background-color: #f9fafb;
        font-size: .72rem;
        transition: background-color .12s ease, box-shadow .12s ease, transform .12s ease;
    }

    .calendar-day span.date-number {
        font-weight: 700;
        font-size: .9rem;
        color: #111827;
    }

    .calendar-day .status-text {
        font-size: .68rem;
        margin-top: 3px;
        opacity: .9;
    }

    .calendar-day .status-pill {
        align-self: flex-start;
        margin-top: 4px;
        padding: 1px 7px;
        border-radius: 999px;
        font-size: .62rem;
        font-weight: 600;
    }

    .calendar-day .corner-dot {
        position: absolute;
        right: 6px;
        top: 6px;
        width: 7px;
        height: 7px;
        border-radius: 999px;
    }

    .calendar-day .status-extra {
        font-size: .64rem;
        margin-top: 3px;
        color: #374151;
        line-height: 1.2;
    }

    .calendar-day .status-extra small {
        font-size: .6rem;
        color: #6b7280;
    }

    /* Día disponible */
    .day-disponible {
        background-color: #ecfdf3;
        color: #166534;
        border-color: #bbf7d0;
    }
    .day-disponible .status-pill {
        background-color: rgba(22, 163, 74, 0.08);
        color: #15803d;
    }
    .day-disponible .corner-dot {
        background-color: #22c55e;
    }

    /* Día ocupado */
    .day-ocupado {
        background-color: #fef2f2;
        color: #7f1d1d;
        border-color: #fecaca;
    }
    .day-ocupado .status-pill {
        background-color: rgba(220, 38, 38, 0.08);
        color: #b91c1c;
    }
    .day-ocupado .corner-dot {
        background-color: #ef4444;
    }

    /* Celdas fuera del mes */
    .day-outside {
        background: transparent;
        border: none;
        pointer-events: none;
    }

    /* Día con reservas clicable */
    .calendar-day-clickable {
        cursor: pointer;
    }
    .calendar-day-clickable:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.15);
    }

    /* LEYENDA ABAJO */
    .calendar-legend-bottom {
        display: flex;
        justify-content: center;
        gap: 40px;
        font-size: .95rem;
        margin-top: 22px;
        color: #4b5563;
    }

    .legend-item {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
    }

    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .legend-disponible { background-color: #22c55e; }
    .legend-ocupado    { background-color: #ef4444; }

    @media (max-width: 992px) {
        .calendar-topbar-inner {
            grid-template-columns: 1fr;
            row-gap: .75rem;
            text-align: center;
        }
        .calendar-topbar-left,
        .calendar-topbar-right {
            justify-content: center;
        }
        .calendar-card {
            padding-inline: 10px;
        }
    }
</style>

<div class="col-12 col-md-9 col-lg-10 content-area">

    <!-- HEADER GENERAL (mismo diseño que salones) -->
    <div class="header-section mb-3">
        <h4 class="header-title mb-0">Calendario de salones 📅</h4>
        <small class="header-subtitle">
            Visualiza los días disponibles y ocupados de tus salones y revisa los eventos de cada fecha.
        </small>
    </div>

    <!-- BARRA MORADA (TOPBAR) -->
    <div class="calendar-topbar">
        <div class="calendar-topbar-inner">

            <!-- IZQUIERDA: botones Anterior / Siguiente -->
            <div class="calendar-topbar-left">
                <a class="btn btn-light"
                   href="<?= base_url('calendario') ?>?id_salon=<?= $idSalonSeleccionado ?>&mes=<?= $prevMes ?>&ano=<?= $prevAno ?>">
                    &laquo; Anterior
                </a>
                <a class="btn btn-light"
                   href="<?= base_url('calendario') ?>?id_salon=<?= $idSalonSeleccionado ?>&mes=<?= $nextMes ?>&ano=<?= $nextAno ?>">
                    Siguiente &raquo;
                </a>
            </div>

            <!-- CENTRO: nombre del mes -->
            <div class="calendar-topbar-center">
                <span class="calendar-current-month">
                    <?= esc($nombreMes . ' ' . $ano) ?>
                </span>
            </div>

            <!-- DERECHA: selector de salón -->
            <div class="calendar-topbar-right">
                <form method="get" class="m-0 p-0 d-flex align-items-center">
                    <input type="hidden" name="mes" value="<?= esc($mes) ?>">
                    <input type="hidden" name="ano" value="<?= esc($ano) ?>">

                    <label class="fw-semibold me-1">Salón:</label>
                    <select name="id_salon" onchange="this.form.submit()">
                        <?php foreach ($salones as $s): ?>
                            <option value="<?= esc($s['id_salon']) ?>"
                                <?= ($idSalonSeleccionado == $s['id_salon']) ? 'selected' : '' ?>>
                                <?= esc($s['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

        </div>
    </div>

    <!-- CALENDARIO -->
    <div class="calendar-shell">
        <div class="calendar-card">

            <!-- Encabezados de días -->
            <div class="calendar-weekdays">
                <div>Lun</div>
                <div>Mar</div>
                <div>Mié</div>
                <div>Jue</div>
                <div>Vie</div>
                <div>Sáb</div>
                <div>Dom</div>
            </div>

            <!-- GRID DEL CALENDARIO -->
            <div class="calendar-grid">
                <?php
                $day        = 1;
                $totalCells = 42; // 6 filas x 7 columnas

                for ($cell = 1; $cell <= $totalCells; $cell++) {

                    // Celdas antes del primer día del mes o después de terminar
                    if ($cell < $startWeekday || $day > $daysInMonth) {
                        echo '<div class="calendar-cell"><div class="calendar-day day-outside"></div></div>';
                        continue;
                    }

                    $fechaStr = sprintf('%04d-%02d-%02d', $ano, $mes, $day);

                    // Si no hay registro explícito, se considera disponible
                    $estado = $disponibilidad[$fechaStr] ?? 'disponible';

                    // Reservas de ese día (confirmadas)
                    $reservasDia = $reservasPorFecha[$fechaStr] ?? [];

                    if ($estado === 'ocupado') {
                        $claseEstado = 'day-ocupado';
                        $textoEstado = 'Ocupado';
                        $pillText    = 'Ocupado';
                    } else {
                        $claseEstado = 'day-disponible';
                        $textoEstado = 'Disponible';
                        $pillText    = 'Disponible';
                    }

                    // Si hay reservas, hacer el día clicable y pasar los datos al frontend
                    $extraClasses = '';
                    $dataAttrs    = '';

                    if (!empty($reservasDia)) {
                        $extraClasses .= ' calendar-day-clickable';

                        // Convertimos el arreglo PHP a JSON seguro para atributo HTML
                        $jsonReservas = htmlspecialchars(
                            json_encode($reservasDia, JSON_UNESCAPED_UNICODE),
                            ENT_QUOTES,
                            'UTF-8'
                        );

                        $dataAttrs = ' data-reservas="' . $jsonReservas . '" data-fecha="' . $fechaStr . '"';
                    }

                    echo '<div class="calendar-cell">';
                    echo '<div class="calendar-day ' . $claseEstado . $extraClasses . '"' . $dataAttrs . '>';

                    // Número de día
                    echo '<span class="date-number">' . $day . '</span>';
                    echo '<span class="corner-dot"></span>';

                    // Texto estado y pill
                    echo '<div class="status-text">' . esc($textoEstado) . '</div>';
                    echo '<div class="status-pill">' . esc($pillText) . '</div>';

                    // Resumen dentro del día (primer cliente + tipo de evento)
                    if (!empty($reservasDia)) {
                        $primeraReserva   = $reservasDia[0];
                        $nombreCliente    = esc($primeraReserva['usuario_nombre']);
                        $tipoEvento       = esc($primeraReserva['tipo_evento']);
                        $extraEventos     = count($reservasDia) - 1;

                        echo '<div class="status-extra">';
                        echo $nombreCliente . ' - ' . $tipoEvento;

                        if ($extraEventos > 0) {
                            echo '<br><small>+' . $extraEventos . ' evento(s) más</small>';
                        }

                        echo '</div>';
                    }

                    echo '</div>';
                    echo '</div>';

                    $day++;
                }
                ?>
            </div>

            <!-- LEYENDA ABAJO -->
            <div class="calendar-legend-bottom">
                <div class="legend-item">
                    <span class="legend-dot legend-disponible"></span>
                    Disponible
                </div>
                <div class="legend-item">
                    <span class="legend-dot legend-ocupado"></span>
                    Ocupado
                </div>
            </div>
        </div>
    </div>

</div> <!-- /.content-area -->

<!-- MODAL DETALLE DE DÍA -->
<div class="modal fade" id="modalDetalleDia" tabindex="-1" aria-labelledby="modalDetalleDiaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDetalleDiaLabel">Detalle del día</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="modalDetalleDiaContenido">
          <!-- aquí se llenan las reservas por JS -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const diaModal    = document.getElementById('modalDetalleDia');
    const modalBodyEl = document.getElementById('modalDetalleDiaContenido');
    const modalTitle  = document.getElementById('modalDetalleDiaLabel');

    // Necesita Bootstrap 5 JS ya cargado en el layout
    const bootstrapModal = diaModal ? new bootstrap.Modal(diaModal) : null;

    // Formatear fecha YYYY-MM-DD a DD/MM/YYYY
    function formatearFecha(fechaStr) {
        const partes = fechaStr.split('-'); // [YYYY, MM, DD]
        if (partes.length !== 3) return fechaStr;
        return partes[2] + '/' + partes[1] + '/' + partes[0];
    }

    document.querySelectorAll('.calendar-day-clickable').forEach(function (cell) {
        cell.addEventListener('click', function () {
            if (!bootstrapModal) return;

            const fecha = this.dataset.fecha;
            let reservas = [];

            try {
                reservas = JSON.parse(this.dataset.reservas || '[]');
            } catch (e) {
                console.error('Error parseando data-reservas', e);
                reservas = [];
            }

            // Título del modal
            modalTitle.textContent = 'Reservas del ' + formatearFecha(fecha);

            if (!reservas.length) {
                modalBodyEl.innerHTML = '<p class="text-muted mb-0">No hay reservas registradas para este día.</p>';
            } else {
                let html = '';

                reservas.forEach(function (r, idx) {
                    html += '<div class="mb-3">';
                    html += '<div class="d-flex justify-content-between align-items-center mb-1">';
                    html += '<strong>Cliente:</strong> <span>' + (r.usuario_nombre || '') + '</span>';
                    html += '</div>';

                    html += '<p class="mb-1"><strong>Tipo de evento:</strong> ' + (r.tipo_evento || '') + '</p>';

                    if (r.numero_invitados) {
                        html += '<p class="mb-1"><strong>Número de invitados:</strong> ' + r.numero_invitados + '</p>';
                    }

                    if (r.hora_inicio || r.hora_fin) {
                        html += '<p class="mb-1"><strong>Horario:</strong> ' +
                            (r.hora_inicio || '') + (r.hora_fin ? ' - ' + r.hora_fin : '') + '</p>';
                    }

                    if (idx < reservas.length - 1) {
                        html += '<hr class="my-2">';
                    }

                    html += '</div>';
                });

                modalBodyEl.innerHTML = html;
            }

            bootstrapModal.show();
        });
    });
});
</script>
