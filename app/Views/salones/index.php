<?php
    // Dirección de tu API FastAPI donde están las imágenes
    // IMPORTANTE: debe terminar con "/"
    $api_base_url = 'http://192.168.1.40:8000/'; 
?>

<style>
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
    .search-box {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        border: 2px solid rgba(102, 126, 234, 0.1);
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .search-box input {
        border: none;
        padding: 1rem 1.5rem;
        font-size: 0.95rem;
    }
    .search-box input:focus {
        outline: none;
        box-shadow: none;
    }
    .search-box button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 1rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .search-box button:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
    .alert-custom {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
        font-weight: 500;
        margin-bottom: 1.5rem;
    }
    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
    }
    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
    }
    .alert-info {
        background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
        color: #0c5460;
    }
    .salon-card {
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: pointer;
        border: 1px solid rgba(0, 0, 0, 0.05);
        background: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }
    .salon-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }
    .salon-card .card-img-top {
        height: 220px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .salon-card:hover .card-img-top {
        transform: scale(1.05);
    }
    .salon-card .no-image {
        height: 220px;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .salon-card .no-image span {
        font-size: 3rem;
        opacity: 0.3;
    }
    .salon-card .card-body {
        padding: 1.5rem;
    }
    .salon-card .card-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.75rem;
    }
    .salon-card .capacity-badge {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        color: #667eea;
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 0.75rem;
    }
    .salon-card .card-description {
        color: #6b7280;
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .salon-card .price-tag {
        font-size: 1.3rem;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .salon-card .btn-action {
        border-radius: 10px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        border: 2px solid;
    }
    .salon-card .btn-edit {
        color: #667eea;
        border-color: #667eea;
        background: white;
    }
    .salon-card .btn-edit:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
    }
    .salon-card .btn-delete {
        color: #ef4444;
        border-color: #ef4444;
        background: white;
    }
    .salon-card .btn-delete:hover {
        background: #ef4444;
        color: white;
        transform: translateY(-2px);
    }
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }
    .empty-state-icon {
        font-size: 5rem;
        margin-bottom: 1.5rem;
        opacity: 0.3;
    }
    .empty-state-text {
        color: #6b7280;
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .header-section {
            padding: 1.5rem;
        }
        .header-title {
            font-size: 1.5rem;
        }
        .btn-add-salon {
            width: 100%;
            justify-content: center;
            margin-top: 1rem;
        }
    }
</style>

<div class="col-12 col-md-9 col-lg-10 content-area">
    <div class="header-section d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h4 class="header-title mb-0">Gestión de salones 🏛️</h4>
            <small class="header-subtitle">Administra los salones que ofreces en EventSpace.</small>
        </div>
        <a href="<?= base_url('salones/crear') ?>" class="btn-add-salon">
            <span>➕</span> Agregar salón
        </a>
    </div>

    <?php if (session()->getFlashdata('msg')): ?>
        <div class="alert alert-success alert-custom"><?= session()->getFlashdata('msg') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-custom"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form method="get">
        <div class="search-box input-group">
            <input type="text" name="q" class="form-control" placeholder="🔍 Buscar salón por nombre..."
                   value="<?= esc($q) ?>">
            <button class="btn" type="submit">Buscar</button>
        </div>
    </form>

    <div class="row g-4">
        <?php if (empty($salones)): ?>
            <div class="col-12">
                <div class="empty-state">
                    <div class="empty-state-icon">🏛️</div>
                    <p class="empty-state-text">Aún no tienes salones registrados.<br>¡Comienza agregando tu primer salón!</p>
                </div>
            </div>
        <?php endif; ?>

        <?php foreach ($salones as $salon): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card salon-card h-100"
                    data-url="<?= base_url('salones/detalle/'.$salon['id_salon']) ?>">
                    
                    <?php if (!empty($salon['imagen_url'])): ?>
                        <img src="<?= $api_base_url . esc($salon['imagen_url']) ?>"
                            class="card-img-top"
                            alt="<?= esc($salon['nombre']) ?>">
                    <?php else: ?>
                        <div class="no-image">
                            <span>🏛️</span>
                        </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= esc($salon['nombre']) ?></h5>
                        
                        <div class="capacity-badge">
                            👥 <?= esc($salon['capacidad_minima']) ?> - <?= esc($salon['capacidad_maxima']) ?> personas
                        </div>
                        
                        <p class="card-description flex-grow-1">
                            <?= esc($salon['descripcion']) ?>
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="price-tag">
                                Desde $<?= number_format($salon['precio_basico'], 2) ?>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= base_url('salones/editar/'.$salon['id_salon']) ?>"
                                   class="btn btn-action btn-edit">✏️ Editar</a>
                                <a href="<?= base_url('salones/eliminar/'.$salon['id_salon']) ?>"
                                   class="btn btn-action btn-delete"
                                   onclick="return confirm('¿Eliminar este salón?')">🗑️ Eliminar</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.salon-card').forEach(function (card) {
        card.addEventListener('click', function (e) {
            // Si el clic viene de un botón o link dentro del grupo de botones, NO navegamos al detalle
            if (e.target.closest('.btn-group')) {
                return;
            }
            var url = this.getAttribute('data-url');
            if (url) {
                window.location.href = url;
            }
        });
    });
});
</script>