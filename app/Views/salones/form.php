<?php
// $salon puede venir con datos (editar) o null (crear)
// $paquetes viene del controlador (array) o []

// Coordenadas iniciales para el mapa
$latInit  = isset($salon['latitud'])  && $salon['latitud']  !== '' ? (float)$salon['latitud']  : 19.04334;
$lngInit  = isset($salon['longitud']) && $salon['longitud'] !== '' ? (float)$salon['longitud'] : -98.20193;
$zoomInit = 13;

// Aseguramos que $paquetes exista
$paquetes = $paquetes ?? [];
?>

<style>
    /* === Mismo estilo que lista de salones === */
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

    .btn-main-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 0.75rem 1.6rem;
        border-radius: 12px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .btn-main-gradient:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }
    .btn-back {
        border-radius: 12px;
        padding: 0.6rem 1.2rem;
        font-weight: 600;
        border: 2px solid rgba(102,126,234,0.3);
        background: white;
        color: #4f46e5;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.3s ease;
    }
    .btn-back:hover {
        background: linear-gradient(135deg, rgba(102,126,234,0.06) 0%, rgba(118,75,162,0.06) 100%);
        transform: translateY(-2px);
    }

    .alert-custom {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
        font-weight: 500;
        margin-bottom: 1.5rem;
    }
    .alert-danger.alert-custom {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
    }

    .form-card {
        border-radius: 20px;
        background: white;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        margin-bottom: 1.5rem;
    }
    .form-card-body {
        padding: 1.5rem 1.75rem 1.75rem 1.75rem;
    }
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.75rem;
    }
    .form-section-subtitle {
        font-size: 0.9rem;
        color: #6b7280;
        margin-bottom: 1rem;
    }

    .form-label.fw-semibold {
        font-size: 0.9rem;
    }

    /* Paquetes */
    .paquete-item {
        border-radius: 14px;
        background: #f9fafb;
        border: 1px solid rgba(148,163,184,0.35);
    }
    .paquete-item .card-body {
        padding: .75rem 1rem;
    }

    /* Mapa */
    #map {
        height: 250px;
        border-radius: 16px;
        border: 1px solid #dee2e6;
        background:#e5e7eb;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .header-section {
            padding: 1.5rem;
        }
        .header-title {
            font-size: 1.5rem;
        }
        .btn-main-gradient,
        .btn-back {
            width: 100%;
            justify-content: center;
            margin-top: .5rem;
        }
    }
</style>

<div class="col-12 col-md-9 col-lg-10 content-area">

    <!-- HEADER -->
    <div class="header-section d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h4 class="header-title mb-0">
                <?= $salon ? 'Editar salón' : 'Agregar salón' ?>
            </h4>
            <small class="header-subtitle">
                Completa los datos del salón, su imagen, sus paquetes y su ubicación en el mapa.
            </small>
        </div>
        <a href="<?= base_url('salones') ?>" class="btn-back">
            <span>←</span> Volver al listado
        </a>
    </div>

    <!-- ERRORES -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-custom">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="post"
          action="<?= $salon ? base_url('salones/actualizar/'.$salon['id_salon']) : base_url('salones/guardar') ?>">

        <?= csrf_field() ?>

        <div class="row g-3">

            <!-- COLUMNA IZQUIERDA -->
            <div class="col-lg-6">
                <div class="form-card">
                    <div class="form-card-body">

                        <div class="form-section-title">Información del salón</div>
                        <div class="form-section-subtitle">
                            Define el nombre, descripción, capacidad, precios y paquetes disponibles.
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nombre del salón</label>
                            <input type="text"
                                   name="nombre"
                                   class="form-control"
                                   required
                                   value="<?= esc($salon['nombre'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Descripción</label>
                            <textarea name="descripcion"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Describe brevemente el tipo de eventos que se realizan en el salón."><?= esc($salon['descripcion'] ?? '') ?></textarea>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col">
                                <label class="form-label fw-semibold">Capacidad mínima</label>
                                <input type="number"
                                       name="capacidad_minima"
                                       class="form-control"
                                       required
                                       value="<?= esc($salon['capacidad_minima'] ?? '') ?>">
                            </div>
                            <div class="col">
                                <label class="form-label fw-semibold">Capacidad máxima</label>
                                <input type="number"
                                       name="capacidad_maxima"
                                       class="form-control"
                                       required
                                       value="<?= esc($salon['capacidad_maxima'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col">
                                <label class="form-label fw-semibold">Precio básico</label>
                                <input type="number"
                                       step="0.01"
                                       name="precio_basico"
                                       id="precio_basico"
                                       class="form-control"
                                       placeholder="Se llenará con el primer paquete"
                                       value="<?= esc($salon['precio_basico'] ?? '') ?>">
                            </div>
                            <div class="col">
                                <label class="form-label fw-semibold">Precio estándar</label>
                                <input type="number"
                                       step="0.01"
                                       name="precio_estandar"
                                       id="precio_estandar"
                                       class="form-control"
                                       placeholder="Se llenará con el segundo paquete"
                                       value="<?= esc($salon['precio_estandar'] ?? '') ?>">
                            </div>
                            <div class="col">
                                <label class="form-label fw-semibold">Precio premium</label>
                                <input type="number"
                                       step="0.01"
                                       name="precio_premium"
                                       id="precio_premium"
                                       class="form-control"
                                       placeholder="Se llenará con el tercer paquete"
                                       value="<?= esc($salon['precio_premium'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- IMAGEN -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ruta de imagen del salón</label>
                            <input type="text"
                                   name="imagen_url"
                                   class="form-control"
                                   value="<?= esc($salon['imagen_url'] ?? '') ?>"
                                   placeholder="Ejemplo: uploads/salones/salon1.png">
                            <small class="text-muted">
                                La imagen debe estar dentro de <code>public/uploads/salones</code>.
                            </small>
                        </div>

                        <!-- PAQUETES -->
                        <hr class="my-4">

                        <h5 class="form-section-title mb-1">Paquetes del salón</h5>
                        <small class="form-section-subtitle d-block mb-3">
                            Los primeros 3 paquetes actualizarán automáticamente los precios Básico, Estándar y Premium.
                        </small>

                        <div id="paquetes-wrapper" class="d-flex flex-column gap-2">

                            <?php
                            // Si no hay paquetes (crear) mostramos al menos uno vacío
                            if (empty($paquetes)) {
                                $paquetes = [[]];
                            }

                            $index = 0;
                            foreach ($paquetes as $p):
                                $index++;
                                // Etiqueta sugerida para los primeros 3
                                $labelSugerido = '';
                                if ($index === 1) $labelSugerido = ' (Básico)';
                                if ($index === 2) $labelSugerido = ' (Estándar)';
                                if ($index === 3) $labelSugerido = ' (Premium)';
                            ?>
                                <div class="card paquete-item border-0">
                                    <div class="card-body py-2">
                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-5">
                                                <label class="form-label mb-1">
                                                    Nombre del paquete<?= $labelSugerido ?>
                                                </label>
                                                <input type="text"
                                                       name="paquete_nombre[]"
                                                       class="form-control form-control-sm"
                                                       placeholder="<?= $index === 1 ? 'Paquete básico' : ($index === 2 ? 'Paquete estándar' : ($index === 3 ? 'Paquete premium' : 'Nombre del paquete')) ?>"
                                                       value="<?= esc($p['nombre_paquete'] ?? '') ?>">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label mb-1">Precio</label>
                                                <input type="number"
                                                       step="0.01" min="0"
                                                       name="paquete_precio[]"
                                                       class="form-control form-control-sm paquete-precio-input"
                                                       value="<?= esc($p['precio'] ?? '') ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label mb-1">Descripción</label>
                                                <input type="text"
                                                       name="paquete_descripcion[]"
                                                       class="form-control form-control-sm"
                                                       placeholder="Ej. Incluye sillas, mesas, mantelería..."
                                                       value="<?= esc($p['descripcion'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                        </div>

                        <button type="button" id="btnAddPaquete"
                                class="btn btn-outline-primary btn-sm mt-2">
                            + Agregar otro paquete
                        </button>

                    </div>
                </div>
            </div><!-- /col izquierda -->

            <!-- COLUMNA DERECHA -->
            <div class="col-lg-6">
                <div class="form-card">
                    <div class="form-card-body">

                        <div class="form-section-title">Ubicación y dirección</div>
                        <div class="form-section-subtitle">
                            Captura la dirección del salón y selecciona su ubicación en el mapa.
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dirección</label>
                            <input type="text"
                                   name="direccion"
                                   class="form-control"
                                   value="<?= esc($salon['direccion'] ?? '') ?>">
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col">
                                <label class="form-label fw-semibold">Colonia</label>
                                <input type="text"
                                       name="colonia"
                                       class="form-control"
                                       value="<?= esc($salon['colonia'] ?? '') ?>">
                            </div>
                            <div class="col">
                                <label class="form-label fw-semibold">Ciudad</label>
                                <input type="text"
                                       name="ciudad"
                                       class="form-control"
                                       value="<?= esc($salon['ciudad'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Estado / Provincia</label>
                            <input type="text"
                                   name="estado_provincia"
                                   class="form-control"
                                   value="<?= esc($salon['estado_provincia'] ?? '') ?>">
                        </div>

                        <!-- MAPA -->
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Ubicación (selecciona en el mapa)</label>
                            <div id="map">
                                <div class="h-100 w-100 d-flex align-items-center justify-content-center text-muted small">
                                    Mapa aquí (Leaflet / OpenStreetMap). Al hacer clic se llenan latitud y longitud.
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col">
                                <label class="form-label fw-semibold">Latitud</label>
                                <input type="text"
                                       name="latitud"
                                       id="latitud"
                                       class="form-control"
                                       value="<?= esc($salon['latitud'] ?? '') ?>"
                                       readonly>
                            </div>
                            <div class="col">
                                <label class="form-label fw-semibold">Longitud</label>
                                <input type="text"
                                       name="longitud"
                                       id="longitud"
                                       class="form-control"
                                       value="<?= esc($salon['longitud'] ?? '') ?>"
                                       readonly>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3 gap-2">
                            <a href="<?= base_url('salones') ?>" class="btn btn-outline-secondary btn-back-cancel">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-main-gradient">
                                💾 Guardar salón
                            </button>
                        </div>

                    </div>
                </div>
            </div><!-- /col derecha -->

        </div><!-- /row -->

    </form>
</div>

<!-- LEAFLET -->
<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
      crossorigin=""/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin="">
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ========= MAPA =========
    var latInit  = <?= json_encode($latInit) ?>;
    var lngInit  = <?= json_encode($lngInit) ?>;
    var zoomInit = <?= json_encode($zoomInit) ?>;

    var map = L.map('map').setView([latInit, lngInit], zoomInit);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var marker = L.marker([latInit, lngInit], {draggable: true}).addTo(map);

    marker.on('dragend', function () {
        var pos = marker.getLatLng();
        document.getElementById('latitud').value  = pos.lat.toFixed(6);
        document.getElementById('longitud').value = pos.lng.toFixed(6);
    });

    map.on('click', function (e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;

        marker.setLatLng(e.latlng);
        document.getElementById('latitud').value  = lat.toFixed(6);
        document.getElementById('longitud').value = lng.toFixed(6);
    });

    // ========= PAQUETES DINÁMICOS =========
    const wrapper = document.getElementById('paquetes-wrapper');
    const btnAdd  = document.getElementById('btnAddPaquete');

    btnAdd.addEventListener('click', function () {
        const item = document.createElement('div');
        item.className = 'card paquete-item border-0';
        item.innerHTML = `
            <div class="card-body py-2">
                <div class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label mb-1">Nombre del paquete</label>
                        <input type="text" name="paquete_nombre[]" class="form-control form-control-sm" placeholder="Nombre del paquete">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Precio</label>
                        <input type="number" step="0.01" min="0"
                               name="paquete_precio[]" class="form-control form-control-sm paquete-precio-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label mb-1">Descripción</label>
                        <input type="text" name="paquete_descripcion[]" class="form-control form-control-sm" placeholder="Ej. Paquete para 100 personas">
                    </div>
                </div>
            </div>
        `;
        wrapper.appendChild(item);
        sincronizarPrecios(); // para tomar en cuenta el nuevo campo
    });

    // ========= SINCRONIZAR PRECIOS CON LOS 3 PRIMEROS PAQUETES =========
    const inputPrecioBasico    = document.getElementById('precio_basico');
    const inputPrecioEstandar  = document.getElementById('precio_estandar');
    const inputPrecioPremium   = document.getElementById('precio_premium');

    function sincronizarPrecios() {
        const preciosPaquetes = wrapper.querySelectorAll('input.paquete-precio-input');

        if (preciosPaquetes[0]) {
            inputPrecioBasico.value = preciosPaquetes[0].value;
        }
        if (preciosPaquetes[1]) {
            inputPrecioEstandar.value = preciosPaquetes[1].value;
        }
        if (preciosPaquetes[2]) {
            inputPrecioPremium.value = preciosPaquetes[2].value;
        }
    }

    // Escuchar cambios en cualquier precio de paquete
    wrapper.addEventListener('input', function (e) {
        if (e.target.matches('input.paquete-precio-input')) {
            sincronizarPrecios();
        }
    });

    // Sincronizar al cargar (por si vienes de editar)
    sincronizarPrecios();
});
</script>
