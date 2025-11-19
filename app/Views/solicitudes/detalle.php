<?php
// Vista: solicitudes/detalle.php
$estadoRaw = strtolower($detalle['estado'] ?? '');
$estadoClase = 'badge-estado-detalle';
if ($estadoRaw === 'pendiente')  $estadoClase .= ' badge-estado-pendiente';
if ($estadoRaw === 'confirmada') $estadoClase .= ' badge-estado-confirmada';
if ($estadoRaw === 'cancelada')  $estadoClase .= ' badge-estado-cancelada';
?>

<style>
    /* HEADER GENERAL (igual a otras vistas) */
    .header-section {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.12) 0%, rgba(118, 75, 162, 0.12) 100%);
        padding: 1.75rem 2rem;
        border-radius: 20px;
        border: 1px solid rgba(102, 126, 234, 0.2);
        margin-bottom: 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
    }
    .header-title {
        font-size: 1.7rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.35rem;
    }
    .header-subtitle {
        color: #6b7280;
        font-size: 0.95rem;
        margin: 0;
    }

    .header-meta {
        display: flex;
        flex-wrap: wrap;
        gap: .4rem;
        margin-top: .4rem;
        font-size: .8rem;
        color: #6b7280;
    }
    .header-meta-item {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: 3px 8px;
        border-radius: 999px;
        background: rgba(255,255,255,0.6);
        border: 1px solid rgba(148,163,184,0.4);
    }

    /* ESTADO */
    .badge-estado-detalle {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: capitalize;
        background-color: #e5e7eb;
        color: #374151;
        white-space: nowrap;
    }
    .badge-estado-pendiente {
        background-color: #fef3c7;
        color: #92400e;
    }
    .badge-estado-confirmada {
        background-color: #dcfce7;
        color: #166534;
    }
    .badge-estado-cancelada {
        background-color: #e5e7eb;
        color: #374151;
    }

    .chip-id {
        border-radius: 999px;
        padding: 4px 10px;
        font-size: .8rem;
        font-weight: 600;
        background: rgba(15,23,42,0.05);
        color: #4b5563;
        display: inline-flex;
        align-items: center;
        gap: .3rem;
    }

    /* TARJETA RESUMEN */
    .summary-card {
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid rgba(148,163,184,0.35);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        margin-bottom: 1.25rem;
        padding: 1.1rem 1.4rem;
    }
    .summary-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: .65rem;
    }
    .summary-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #111827;
        display: flex;
        align-items: center;
        gap: .4rem;
    }
    .summary-title span.icon {
        font-size: 1.4rem;
    }
    .summary-sub {
        font-size: .85rem;
        color: #6b7280;
    }
    .summary-tags {
        display: flex;
        flex-wrap: wrap;
        gap: .35rem;
        font-size: .78rem;
    }
    .summary-tag {
        border-radius: 999px;
        padding: 3px 9px;
        background: #f3f4f6;
        color: #4b5563;
        display: inline-flex;
        align-items: center;
        gap: .3rem;
    }

    /* Tarjetas detalle */
    .detalle-card {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        background: #ffffff;
        height: 100%;
    }

    .detalle-card .card-header {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 600;
        font-size: .9rem;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: #6b7280;
        padding: .75rem 1rem;
        display: flex;
        align-items: center;
        gap: .4rem;
    }

    .detalle-card .card-header span.icon {
        font-size: 1.1rem;
    }

    .detalle-card .card-body {
        font-size: .9rem;
        color: #374151;
        padding: 1rem 1.1rem 1.1rem;
    }

    .detalle-card p strong {
        color: #111827;
        font-weight: 600;
    }

    .detalle-card-cliente {
        border-top: 3px solid #6366f1; /* morado */
    }

    .detalle-card-salon {
        border-top: 3px solid #f97316; /* naranja */
    }

    .detalle-card-paquete {
        border-top: 3px solid #22c55e; /* verde */
    }

    .detalle-card-paquete hr {
        margin: .6rem 0 .8rem;
    }

    .detalle-total {
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
    }

    .detalle-total span.muted {
        font-size: .9rem;
        font-weight: 500;
        color: #6b7280;
        margin-right: .25rem;
    }

    /* ACCIONES */
    .detalle-actions {
        margin-top: 1.75rem;
        display: flex;
        justify-content: flex-end;
        gap: .75rem;
    }

    .detalle-actions .btn {
        border-radius: 999px;
        padding-inline: 1.4rem;
        font-weight: 600;
    }

    .detalle-actions .btn-outline-secondary {
        border-width: 1px;
    }

    .detalle-actions .btn-success {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        border: none;
    }
    .detalle-actions .btn-success:hover {
        background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
    }

    .detalle-actions .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
        border: none;
    }
    .detalle-actions .btn-danger:hover {
        background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%);
    }

    @media (max-width: 768px) {
        .header-section {
            flex-direction: column;
            padding: 1.4rem 1.2rem;
        }
        .detalle-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }
        .detalle-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="col-12 col-md-9 col-lg-10 content-area">

    <!-- HEADER -->
    <div class="header-section">
        <div>
            <h4 class="header-title mb-0">
                Detalle de solicitud
            </h4>
            <div class="header-meta">
                <div class="header-meta-item">
                    <span>🔢</span> ID #<?= esc($detalle['id_solicitud']) ?>
                </div>
                <div class="header-meta-item">
                    <span>📅</span> <?= esc($detalle['fecha_evento']) ?>
                </div>
                <div class="header-meta-item">
                    <span>🏛️</span> <?= esc($detalle['salon_nombre']) ?>
                </div>
            </div>
            <p class="header-subtitle mt-2">
                Revisa la información del cliente, salón y paquete antes de tomar una decisión.
            </p>
        </div>
        <div>
            <?php if (!empty($estadoRaw)): ?>
                <span class="<?= $estadoClase ?>">
                    <?= ucfirst($estadoRaw) ?>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- TARJETA RESUMEN -->
    <div class="summary-card">
        <div class="summary-top">
            <div>
                <div class="summary-title">
                    <span class="icon">🎉</span>
                    <?= esc($detalle['tipo_evento']) ?> para <?= esc($detalle['numero_invitados']) ?> invitados
                </div>
                <div class="summary-sub">
                    <?= esc($detalle['usuario_nombre']) ?> solicita el salón <strong><?= esc($detalle['salon_nombre']) ?></strong>
                    el día <strong><?= esc($detalle['fecha_evento']) ?></strong> de
                    <?= esc($detalle['hora_inicio']) ?> a <?= esc($detalle['hora_fin']) ?>.
                </div>
            </div>
            <div class="text-end">
                <div class="summary-sub mb-1">Total estimado</div>
                <div class="detalle-total">
                    <span class="muted">$</span><?= number_format($detalle['precio_total'], 2) ?>
                </div>
            </div>
        </div>

        <div class="summary-tags">
            <span class="summary-tag">
                🧾 Paquete: <strong><?= esc($detalle['nombre_paquete']) ?></strong>
            </span>
            <span class="summary-tag">
                👤 Cliente: <?= esc($detalle['usuario_nombre']) ?>
            </span>
            <span class="summary-tag">
                📞 <?= esc($detalle['telefono']) ?>
            </span>
        </div>
    </div>

    <!-- TARJETAS DETALLE -->
    <div class="row g-3">
        <!-- Información del cliente -->
        <div class="col-md-4">
            <div class="card detalle-card detalle-card-cliente">
                <div class="card-header">
                    <span class="icon">👤</span> Información del cliente
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Nombre:</strong><br>
                        <?= esc($detalle['usuario_nombre']) ?>
                    </p>
                    <p class="mb-2">
                        <strong>Correo:</strong><br>
                        <?= esc($detalle['correo_electronico']) ?>
                    </p>
                    <p class="mb-0">
                        <strong>Teléfono:</strong><br>
                        <?= esc($detalle['telefono']) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Detalle del salón -->
        <div class="col-md-4">
            <div class="card detalle-card detalle-card-salon">
                <div class="card-header">
                    <span class="icon">🏛️</span> Detalle del salón
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Salón:</strong><br>
                        <?= esc($detalle['salon_nombre']) ?>
                    </p>
                    <p class="mb-2">
                        <strong>Fecha:</strong><br>
                        <?= esc($detalle['fecha_evento']) ?>
                    </p>
                    <p class="mb-2">
                        <strong>Horario:</strong><br>
                        <?= esc($detalle['hora_inicio']) ?> - <?= esc($detalle['hora_fin']) ?>
                    </p>
                    <p class="mb-2">
                        <strong>Tipo de evento:</strong><br>
                        <?= esc($detalle['tipo_evento']) ?>
                    </p>
                    <p class="mb-0">
                        <strong>Invitados:</strong><br>
                        <?= esc($detalle['numero_invitados']) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Paquete seleccionado -->
        <div class="col-md-4">
            <div class="card detalle-card detalle-card-paquete">
                <div class="card-header">
                    <span class="icon">📦</span> Paquete seleccionado
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Paquete:</strong><br>
                        <?= esc($detalle['nombre_paquete']) ?>
                    </p>
                    <p class="mb-2">
                        <strong>Precio paquete:</strong><br>
                        $<?= number_format($detalle['precio_paquete'], 2) ?>
                    </p>
                    <p class="mb-2">
                        <strong>Servicios adicionales:</strong><br>
                        <?= esc($detalle['servicios_adicionales'] ?: 'Sin servicios adicionales') ?>
                    </p>
                    <hr>
                    <p class="mb-0 detalle-total">
                        <span class="muted">Total:</span>
                        $<?= number_format($detalle['precio_total'], 2) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- ACCIONES -->
    <div class="detalle-actions">
        <a href="<?= base_url('solicitudes') ?>" class="btn btn-outline-secondary">
            Volver
        </a>

        <form action="<?= base_url('solicitudes/cambiar-estado/'.$detalle['id_solicitud'].'/confirmada') ?>" method="post">
            <?= csrf_field() ?>
            <button class="btn btn-success" type="submit">
                Aceptar
            </button>
        </form>

        <form action="<?= base_url('solicitudes/cambiar-estado/'.$detalle['id_solicitud'].'/cancelada') ?>" method="post">
            <?= csrf_field() ?>
            <button class="btn btn-danger" type="submit">
                Cancelar
            </button>
        </form>
    </div>

</div> <!-- /.content-area -->
