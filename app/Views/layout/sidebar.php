<div class="col-12 col-md-3 col-lg-2 sidebar d-flex flex-column">
    <div class="mb-4">
        <span class="navbar-brand">EventSpace</span>
    </div>

    <p class="menu-title">MENÚ</p>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="<?= base_url('dashboard') ?>"
               class="nav-link <?= uri_string() == 'dashboard' ? 'active' : '' ?>">
                📊 Inicio
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url('salones') ?>"
               class="nav-link <?= strpos(uri_string(), 'salones') === 0 ? 'active' : '' ?>">
                🏛️ Gestionar salones
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url('calendario') ?>"
               class="nav-link <?= strpos(uri_string(), 'calendario') === 0 ? 'active' : '' ?>">
                📅 Calendario de salones
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= base_url('solicitudes') ?>"
               class="nav-link <?= strpos(uri_string(), 'solicitudes') === 0 ? 'active' : '' ?>">
                📝 Solicitudes de cotización
            </a>
        </li>
    </ul>

    <hr>
    
    <div class="mt-auto">
        <div class="user-info mb-3">
            <div class="user-name"><?= esc(session()->get('nombre')) ?></div>
            <div class="user-role">Dueño</div>
        </div>
        <a href="<?= base_url('logout') ?>" class="btn btn-logout w-100">
            🚪 Cerrar sesión
        </a>
    </div>
</div>