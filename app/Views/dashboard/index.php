<style>
        .welcome-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            padding: 2.5rem;
            border-radius: 20px;
            border: 1px solid rgba(102, 126, 234, 0.2);
            backdrop-filter: blur(10px);
        }
        .welcome-title {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }
        .welcome-subtitle {
            font-size: 1.1rem;
            color: #6b7280;
            margin: 0;
            font-weight: 500;
        }
        .dashboard-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        .dashboard-card:hover::before {
            transform: scaleX(1);
        }
        .card-salones {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(255, 255, 255, 1) 100%);
        }
        .card-calendario {
            background: linear-gradient(135deg, rgba(118, 75, 162, 0.05) 0%, rgba(255, 255, 255, 1) 100%);
        }
        .card-solicitudes {
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.05) 0%, rgba(255, 255, 255, 1) 100%);
        }
        .card-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            display: inline-block;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .card-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1rem;
        }
        .card-description {
            color: #6b7280;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex: 1;
        }
        .btn-card {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            margin-top: auto;
        }
        .btn-card:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-card .arrow {
            margin-left: 0.5rem;
            transition: transform 0.3s ease;
            font-size: 1.2rem;
        }
        .btn-card:hover .arrow {
            transform: translateX(5px);
        }

        @media (max-width: 768px) {
            .welcome-section {
                padding: 1.5rem;
            }
            .welcome-title {
                font-size: 1.5rem;
            }
            .dashboard-card {
                padding: 1.5rem;
            }
            .card-icon {
                font-size: 2.5rem;
            }
        }
</style>

<div class="col-12 col-md-9 col-lg-10 content-area">
    <div class="welcome-section mb-4">
        <h2 class="welcome-title">¡Hola, <?= esc($nombre) ?>! 👋</h2>
        <p class="welcome-subtitle">¿Qué deseas hacer hoy?</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="dashboard-card card-salones">
                <div class="card-icon">🏛️</div>
                <div class="card-content">
                    <h5 class="card-title">Gestionar salones</h5>
                    <p class="card-description">
                        Agrega, edita o elimina tus salones. Administra su información y precios.
                    </p>
                    <a href="<?= base_url('salones') ?>" class="btn-card">
                        Ir a salones
                        <span class="arrow">→</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-card card-calendario">
                <div class="card-icon">📅</div>
                <div class="card-content">
                    <h5 class="card-title">Ver calendario</h5>
                    <p class="card-description">
                        Consulta la disponibilidad de tus salones y visualiza los días ocupados.
                    </p>
                    <a href="<?= base_url('calendario') ?>" class="btn-card">
                        Ver calendario
                        <span class="arrow">→</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-card card-solicitudes">
                <div class="card-icon">📝</div>
                <div class="card-content">
                    <h5 class="card-title">Solicitudes de cotización</h5>
                    <p class="card-description">
                        Revisa las solicitudes de tus clientes y confirma o cancela eventos.
                    </p>
                    <a href="<?= base_url('solicitudes') ?>" class="btn-card">
                        Ver solicitudes
                        <span class="arrow">→</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>