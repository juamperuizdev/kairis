<aside class="hz-sidebar" aria-label="Menú principal">
    <div class="hz-sidebar-head">
        <a class="hz-brand" href="<?= base_url('dashboard/') ?>">
            <span class="hz-brand-mark"><i class="fa-solid fa-k"></i></span>
            <span>Kairis</span>
        </a>
    </div>

    <nav>

        <p class="hz-menu-label">General</p>
        <ul>
            <li><a class="hz-menu-item <?= (!empty($page) && $page == 'dashboard') ? 'is-active' : '' ?>" <?= (!empty($page) && $page == 'dashboard') ? 'aria-current="page"' : '' ?>href="<?= base_url('dashboard/') ?>"><span class="icon"><i class="fa-solid fa-gauge-high"></i></span> <span>Dashboard</span></a></li>
        </ul>

        <p class="hz-menu-label">Gestión</p>
        <ul>
            <li><a class="hz-menu-item <?= (!empty($page) && $page == 'clients') ? 'is-active' : '' ?>" <?= (!empty($page) && $page == 'clients') ? 'aria-current="page"' : '' ?>href="<?= base_url('clients/') ?>"><span class="icon"><i class="fa-solid fa-building"></i></span> <span>Clientes</span></a></li>
            <li><a class="hz-menu-item <?= (!empty($page) && $page == 'contacts') ? 'is-active' : '' ?>" <?= (!empty($page) && $page == 'contacts') ? 'aria-current="page"' : '' ?>href="<?= base_url('contacts/') ?>"><span class="icon"><i class="fa-solid fa-address-book"></i></span> <span>Contactos</span></a></li>
            <li><a class="hz-menu-item <?= (!empty($page) && $page == 'projects') ? 'is-active' : '' ?>" <?= (!empty($page) && $page == 'projects') ? 'aria-current="page"' : '' ?>href="<?= base_url('projects/') ?>"><span class="icon"><i class="fa-solid fa-diagram-project"></i></span> <span>Proyectos</span></a></li>
            <li><a class="hz-menu-item <?= (!empty($page) && $page == 'tasks') ? 'is-active' : '' ?>" <?= (!empty($page) && $page == 'tasks') ? 'aria-current="page"' : '' ?>href="<?= base_url('tasks/') ?>"><span class="icon"><i class="fa-solid fa-list-check"></i></span> <span>Tareas</span></a></li>
            <li><a class="hz-menu-item <?= (!empty($page) && $page == 'services') ? 'is-active' : '' ?>" <?= (!empty($page) && $page == 'services') ? 'aria-current="page"' : '' ?>href="<?= base_url('services/') ?>"><span class="icon"><i class="fa-solid fa-server"></i></span> <span>Servicios</span></a></li>
        </ul>

        <p class="hz-menu-label">Sistema</p>
        <ul>
            <li><a class="hz-menu-item <?= (!empty($page) && $page == 'audit') ? 'is-active' : '' ?>" <?= (!empty($page) && $page == 'audit') ? 'aria-current="page"' : '' ?>href="<?= base_url('audit/') ?>"><span class="icon"><i class="fa-solid fa-clipboard-list"></i></span> <span>Auditoría</span></a></li>
            <li><a class="hz-menu-item <?= (!empty($page) && $page == 'providers') ? 'is-active' : '' ?>" <?= (!empty($page) && $page == 'providers') ? 'aria-current="page"' : '' ?>href="<?= base_url('providers/') ?>"><span class="icon"><i class="fa-solid fa-truck"></i></span> <span>Proveedores</span></a></li>
            <li><a class="hz-menu-item <?= (!empty($page) && $page == 'administrators') ? 'is-active' : '' ?>" <?= (!empty($page) && $page == 'administrators') ? 'aria-current="page"' : '' ?>href="<?= base_url('administrators/') ?>"><span class="icon"><i class="fa-solid fa-users-gear"></i></span> <span>Administradores</span></a></li>
        </ul>

    </nav>

</aside>