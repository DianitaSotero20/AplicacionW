<?php
    // Dirección base para imágenes desde la API
    $api_base_url = 'http://192.168.1.40:8000/';

    // Coordenadas
    $lat = isset($salon['latitud']) ? floatval($salon['latitud']) : null;
    $lng = isset($salon['longitud']) ? floatval($salon['longitud']) : null;

    // Centro por defecto si no hay coordenadas
    $defaultLat = 19.432608; // CDMX
    $defaultLng = -99.133209;

    $direccion_completa = trim(
        ($salon['direccion'] ?? '') . ' ' .
        ($salon['colonia'] ?? '')   . ' ' .
        ($salon['ciudad'] ?? '')    . ' ' .
        ($salon['estado_provincia'] ?? '')
    );
?>

<!-- Leaflet CSS (si no lo tienes en el layout) -->
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<style>
    /* ==== Estilo igual al listado de salones ==== */
    .header-section {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        padding: 2rem;
        border-radius: 20px;
        border: 1px solid rgba(102, 126, 234, 0.2);
        margin-bottom: 2rem;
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
    .btn-add-salon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-add-salon:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }

    /* Botón volver, mismo estilo pero variante clara */
    .btn-back {
        border-radius: 12px;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        border: 2px solid rgba(102,126,234,0.4);
        background: white;
        color: #4f46e5;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.3s ease;
    }
    .btn-back:hover {
        background: linear-gradient(135deg, rgba(102,126,234,0.08) 0%, rgba(118,75,162,0.08) 100%);
        transform: translateY(-2px);
    }

    /* Tarjetas del detalle */
    .detail-card {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.05);
        background: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.5rem;
    }
    .detail-card-body {
        padding: 1.5rem 1.75rem;
    }
    .detail-card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.75rem;
    }

    /* Imagen principal */
    .detail-main-image {
        height: 320px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .detail-card:hover .detail-main-image {
        transform: scale(1.02);
    }
    .detail-no-image {
        height: 320px;
        background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        font-weight: 500;
    }

    /* Descripción */
    .detail-description {
        color: #6b7280;
        font-size: 0.95rem;
        line-height: 1.7;
        margin: 0;
    }

    /* Mapa */
    #map-detalle {
        height: 260px;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        background: #e5e7eb;
    }
    .map-note {
        color: #6b7280;
        font-size: 0.8rem;
    }

    /* Info general */
    .info-item-label {
        font-weight: 600;
        color: #374151;
        font-size: 0.9rem;
    }
    .info-item-value {
        color: #4b5563;
        font-size: 0.9rem;
        margin-bottom: 0.4rem;
    }
    .price-highlight {
        font-size: 1.3rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.4rem;
    }

    /* Paquetes */
    .package-item {
        padding: 0.6rem 0;
        border-bottom: 1px solid #e5e7eb;
    }
    .package-item:last-child {
        border-bottom: none;
    }
    .package-name {
        font-weight: 600;
        color: #111827;
        font-size: 0.95rem;
    }
    .package-price {
        font-weight: 600;
        color: #4f46e5;
        font-size: 0.9rem;
    }
    .package-desc {
        color: #6b7280;
        font-size: 0.85rem;
    }

    @media (max-width: 768px) {
        .header-section {
            padding: 1.5rem;
        }
        .header-title {
            font-size: 1.5rem;
        }
        .btn-add-salon, .btn-back {
            width: 100%;
            justify-content: center;
            margin-top: 0.75rem;
        }
    }
</style>

<div class="col-12 col-md-9 col-lg-10 content-area">

    <!-- Encabezado con mismo estilo que el listado -->
    <div class="header-section d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h4 class="header-title mb-0"><?= esc($salon['nombre']) ?></h4>
            <small class="header-subtitle">Detalles del salón y ubicación en el mapa.</small>
        </div>
        <a href="<?= base_url('salones') ?>" class="btn-back">
            <span>←</span> Volver al listado
        </a>
    </div>

    <div class="row g-4">

        <!-- COLUMNA IZQUIERDA: Imagen + Descripción + Mapa -->
        <div class="col-lg-8">

            <!-- Imagen -->
            <div class="detail-card">
                <?php if (!empty($salon['imagen_url'])): ?>
                    <img src="<?= $api_base_url . esc($salon['imagen_url']) ?>"
                         alt="<?= esc($salon['nombre']) ?>"
                         class="detail-main-image">
                <?php else: ?>
                    <div class="detail-no-image">
                        Sin imagen de este salón
                    </div>
                <?php endif; ?>
            </div>

            <!-- Descripción -->
            <div class="detail-card">
                <div class="detail-card-body">
                    <h5 class="detail-card-title">Descripción</h5>
                    <p class="detail-description">
                        <?= nl2br(esc($salon['descripcion'] ?? 'Sin descripción.')) ?>
                    </p>
                </div>
            </div>

            <!-- Mapa -->
            <div class="detail-card">
                <div class="detail-card-body">
                    <h5 class="detail-card-title">Ubicación en el mapa</h5>
                    <div id="map-detalle"></div>
                    <?php if (empty($lat) || empty($lng)): ?>
                        <small class="map-note d-block mt-2">
                            No hay coordenadas guardadas para este salón, se muestra un centro por defecto.
                        </small>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- COLUMNA DERECHA: Información general + Paquetes -->
        <div class="col-lg-4">

            <!-- Información general -->
            <div class="detail-card">
                <div class="detail-card-body">
                    <h5 class="detail-card-title">Información general</h5>

                    <div class="mb-2">
                        <div class="info-item-label">Capacidad</div>
                        <div class="info-item-value">
                            <?= esc($salon['capacidad_minima']) ?> - <?= esc($salon['capacidad_maxima']) ?> personas
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="info-item-label">Precio básico desde</div>
                        <div class="price-highlight">
                            $<?= number_format($salon['precio_basico'], 2) ?>
                        </div>
                    </div>

                    <?php if (!empty($salon['precio_estandar'])): ?>
                        <div class="mb-2">
                            <div class="info-item-label">Precio estándar</div>
                            <div class="info-item-value">
                                $<?= number_format($salon['precio_estandar'], 2) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($salon['precio_premium'])): ?>
                        <div class="mb-2">
                            <div class="info-item-label">Precio premium</div>
                            <div class="info-item-value">
                                $<?= number_format($salon['precio_premium'], 2) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($direccion_completa !== ''): ?>
                        <div class="mt-3">
                            <div class="info-item-label">Ubicación</div>
                            <div class="info-item-value">
                                <?= esc($direccion_completa) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Paquetes disponibles -->
            <?php if (!empty($paquetes)): ?>
                <div class="detail-card">
                    <div class="detail-card-body">
                        <h5 class="detail-card-title">Paquetes disponibles</h5>

                        <?php foreach ($paquetes as $paq): ?>
                            <div class="package-item">
                                <div class="d-flex justify-content-between">
                                    <span class="package-name"><?= esc($paq['nombre_paquete']) ?></span>
                                    <span class="package-price">$<?= number_format($paq['precio'], 2) ?></span>
                                </div>
                                <?php if (!empty($paq['descripcion'])): ?>
                                    <div class="package-desc">
                                        <?= esc($paq['descripcion']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>

</div> <!-- /.content-area -->

<!-- Leaflet JS (si no lo tienes en el layout) -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var hasCoords   = <?= ($lat !== null && $lng !== null) ? 'true' : 'false' ?>;
    var lat         = hasCoords ? <?= $lat ?? $defaultLat ?> : <?= $defaultLat ?>;
    var lng         = hasCoords ? <?= $lng ?? $defaultLng ?> : <?= $defaultLng ?>;

    var map = L.map('map-detalle').setView([lat, lng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    if (hasCoords) {
        L.marker([lat, lng]).addTo(map);
    }

    setTimeout(function () {
        map.invalidateSize();
    }, 300);
});
</script>
