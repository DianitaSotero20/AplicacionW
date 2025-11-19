<?php
    // URL base de tu API FastAPI (IMPORTANTE: que termine con "/")
    $api_base_url = 'http://192.168.1.40:8000/';
?>

<style>
    /* ==== Header general (igual que salones / calendario) ==== */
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

    .solicitudes-wrapper {
        max-width: 1150px;
        margin: 0 auto;
    }

    .solicitudes-header h4 {
        font-size: 2.1rem;
        font-weight: 800;
        color: #111827;
    }

    .solicitudes-header small {
        font-size: 1.05rem;
        color: #6b7280;
    }

    /* ==== FILTROS ==== */
    .filters-bar {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 18px;
        font-size: .88rem;
    }

    .filters-bar-label {
        font-weight: 600;
        color: #6b7280;
    }

    .filters-bar .form-select {
        border-radius: 999px;
        font-size: .85rem;
        padding-inline: 0.9rem;
        max-width: 220px;
    }

    /* ==========================================
       NUEVO DISEÑO TARJETA DE SOLICITUD
       ========================================== */
    .solicitud-card-pro {
        display: grid;
        grid-template-columns: 230px minmax(0, 1fr) 190px;
        gap: 14px;
        padding: 16px 18px;
        border-radius: 24px;
        background: radial-gradient(circle at top left, #eef2ff 0%, #ffffff 50%, #f9fafb 100%);
        border: 1px solid rgba(148, 163, 184, 0.35);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.10);
        position: relative;
        overflow: hidden;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .solicitud-card-pro::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(129,140,248,0.12), transparent 45%);
        pointer-events: none;
    }

    .solicitud-card-pro:hover {
        transform: translateY(-4px);
        border-color: rgba(129, 140, 248, 0.9);
        box-shadow: 0 20px 45px rgba(79, 70, 229, 0.28);
    }

    .solicitud-card-pro > * {
        position: relative;
        z-index: 1;
    }

    /* Columna 1: Imagen */
    .solicitud-img-wrapper {
        border-radius: 18px;
        overflow: hidden;
        background: #e5e7eb;
        position: relative;
    }

    .solicitud-img {
        width: 100%;
        height: 145px;
        object-fit: cover;
        display: block;
        transition: transform .35s ease;
    }

    .solicitud-card-pro:hover .solicitud-img {
        transform: scale(1.06);
    }

    .solicitud-img-placeholder {
        height: 145px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at 30% 20%, rgba(148,163,184,0.55), rgba(148,163,184,0.18));
        color: #f9fafb;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    /* Columna 2: Información principal */
    .solicitud-main {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .solicitud-header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
    }

    .solicitud-title {
        font-size: 1rem;
        font-weight: 800;
        color: #111827;
        margin-bottom: 2px;
    }

    .solicitud-subtitle {
        font-size: 0.82rem;
        color: #6b7280;
    }

    /* Chips de info resumida */
    .solicitud-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 4px;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600;
        background: rgba(243, 244, 246, 0.9);
        color: #4b5563;
    }

    .chip-icon {
        font-size: 0.9rem;
    }

    .solicitud-meta {
        margin-top: 4px;
        font-size: 0.83rem;
        color: #4b5563;
        line-height: 1.4;
    }

    .solicitud-meta strong {
        color: #111827;
    }

    .solicitud-total {
        margin-top: 4px;
        font-weight: 800;
        font-size: 0.92rem;
        color: #111827;
    }

    /* Columna 3: Estado y acciones */
    .solicitud-side {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: space-between;
        gap: 8px;
    }

    .badge-estado {
        display: inline-flex;
        align-items: center;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: capitalize;
        box-shadow: 0 0 0 1px rgba(148, 163, 184, 0.7);
        white-space: nowrap;
    }
    .badge-pendiente {
        background-color: #fef3c7;
        color: #92400e;
    }
    .badge-confirmada {
        background-color: #dcfce7;
        color: #166534;
    }
    .badge-cancelada {
        background-color: #e5e7eb;
        color: #374151;
    }

    .solicitud-side label {
        font-size: 0.75rem;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: .08em;
    }

    .solicitud-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 6px;
    }

    .solicitud-actions form {
        margin: 0;
    }

    .btn-solicitud {
        border-radius: 999px;
        font-weight: 600;
        padding: 0.3rem 1.1rem;
        font-size: 0.8rem;
    }

    .btn-solicitud:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.18);
    }

    .btn-outline-primary.btn-solicitud {
        border-width: 1px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .solicitud-card-pro {
            grid-template-columns: 220px minmax(0,1fr);
            grid-template-rows: auto auto;
            grid-template-areas:
                "img main"
                "img side";
        }
        .solicitud-img-wrapper { grid-area: img; }
        .solicitud-main { grid-area: main; }
        .solicitud-side {
            grid-area: side;
            align-items: flex-start;
        }
    }

    @media (max-width: 768px) {
        .solicitud-card-pro {
            grid-template-columns: minmax(0,1fr);
            grid-template-areas:
                "img"
                "main"
                "side";
        }
        .solicitud-img-wrapper,
        .solicitud-img-placeholder,
        .solicitud-img {
            height: 160px;
        }
        .solicitud-side {
            align-items: flex-start;
        }
        .solicitud-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 576px) {
        .solicitud-card-pro {
            padding: 12px 12px;
        }
        .solicitud-title {
            font-size: 0.95rem;
        }
    }
</style>

<div class="col-12 col-md-9 col-lg-10 content-area">

    <!-- HEADER GENERAL -->
    <div class="header-section mb-3">
        <h4 class="header-title mb-0">Solicitudes de cotización 📝</h4>
        <small class="header-subtitle">
            Revisa las solicitudes de tus clientes y confirma o cancela eventos fácilmente.
        </small>
    </div>

    <div class="solicitudes-wrapper">

        <div class="mb-4 solicitudes-header" style="margin-bottom: 22px !important;">
            <h4 class="fw-bold mb-1">Resumen de solicitudes</h4>
            <small class="text-muted">Filtra por estado y ordena por fecha para gestionar mejor tus eventos.</small>
        </div>

        <?php if (session()->getFlashdata('msg')): ?>
            <div class="alert alert-success py-2"><?= session()->getFlashdata('msg') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <!-- FILTROS -->
        <form method="get" class="filters-bar">
            <span class="filters-bar-label">Filtrar por:</span>

            <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todos los estados</option>
                <option value="pendiente"  <?= $estado === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                <option value="confirmada" <?= $estado === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                <option value="cancelada"  <?= $estado === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
            </select>

            <select name="orden" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="reciente" <?= $orden === 'reciente' ? 'selected' : '' ?>>Más recientes primero</option>
                <option value="antiguo"  <?= $orden === 'antiguo'  ? 'selected' : '' ?>>Más antiguos primero</option>
            </select>
        </form>

        <div class="row g-3">
            <?php if (empty($solicitudes)): ?>
                <div class="col-12">
                    <div class="alert alert-info mb-0">No hay solicitudes con los filtros seleccionados.</div>
                </div>
            <?php endif; ?>

            <?php foreach ($solicitudes as $sol): ?>
                <?php
                    $badgeClass = 'badge-pendiente';
                    if ($sol['estado'] === 'confirmada') $badgeClass = 'badge-confirmada';
                    if ($sol['estado'] === 'cancelada')  $badgeClass = 'badge-cancelada';
                ?>
                <div class="col-12">
                    <div class="solicitud-card-pro">

                        <!-- Columna imagen -->
                        <div class="solicitud-img-wrapper">
                            <?php if (!empty($sol['imagen_url'])): ?>
                                <img src="<?= $api_base_url . esc($sol['imagen_url']) ?>"
                                     alt="Salón"
                                     class="solicitud-img">
                            <?php else: ?>
                                <div class="solicitud-img-placeholder">
                                    SIN IMAGEN
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Columna info principal -->
                        <div class="solicitud-main">
                            <div class="solicitud-header-row">
                                <div>
                                    <div class="solicitud-title"><?= esc($sol['salon_nombre']) ?></div>
                                    <div class="solicitud-subtitle">
                                        <?= esc($sol['tipo_evento']) ?> · <?= esc($sol['numero_invitados']) ?> invitados
                                    </div>
                                </div>
                            </div>

                            <div class="solicitud-chips">
                                <div class="chip">
                                    <span class="chip-icon">📅</span>
                                    <?= esc($sol['fecha_evento']) ?>
                                </div>
                                <div class="chip">
                                    <span class="chip-icon">⏰</span>
                                    <?= esc($sol['hora_inicio']) ?> – <?= esc($sol['hora_fin']) ?>
                                </div>
                                <div class="chip">
                                    <span class="chip-icon">🎟️</span>
                                    <?= esc($sol['nombre_paquete']) ?>
                                </div>
                            </div>

                            <div class="solicitud-meta">
                                <strong>Cliente:</strong> <?= esc($sol['usuario_nombre'] ?? 'N/D') ?>
                            </div>

                            <div class="solicitud-total">
                                Total: $<?= number_format($sol['precio_total'], 2) ?>
                            </div>
                        </div>

                        <!-- Columna derecha: estado + acciones -->
                        <div class="solicitud-side">
                            <div>
                                <label>Estado</label><br>
                                <span class="badge-estado <?= $badgeClass ?>">
                                    <?= ucfirst($sol['estado']) ?>
                                </span>
                            </div>

                            <div class="solicitud-actions">
                                <a href="<?= base_url('solicitudes/detalle/'.$sol['id_solicitud']) ?>"
                                   class="btn btn-outline-primary btn-sm btn-solicitud">
                                    Ver detalles
                                </a>

                                <?php if ($sol['estado'] === 'pendiente'): ?>
                                    <form action="<?= base_url('solicitudes/cambiar-estado/'.$sol['id_solicitud'].'/confirmada') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-success btn-sm btn-solicitud" type="submit">Aceptar</button>
                                    </form>
                                    <form action="<?= base_url('solicitudes/cambiar-estado/'.$sol['id_solicitud'].'/cancelada') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-danger btn-sm btn-solicitud" type="submit">Cancelar</button>
                                    </form>
                                <?php elseif ($sol['estado'] === 'confirmada'): ?>
                                    <form action="<?= base_url('solicitudes/cambiar-estado/'.$sol['id_solicitud'].'/cancelada') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-danger btn-sm btn-solicitud" type="submit">Cancelar</button>
                                    </form>
                                <?php elseif ($sol['estado'] === 'cancelada'): ?>
                                    <form action="<?= base_url('solicitudes/cambiar-estado/'.$sol['id_solicitud'].'/confirmada') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-success btn-sm btn-solicitud" type="submit">Aceptar</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

</div>
