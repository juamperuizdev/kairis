<header class="hz-topbar">
    <div class="is-flex is-align-items-center" style="gap: .6rem;">
        <button class="hz-icon-button is-hidden-tablet" type="button" data-action="toggle-sidebar" aria-label="Abrir menú">
            <i class="fa-solid fa-bars fa-lg"></i>
        </button>

        <a href="<?= base_url('dashboard/') ?>" class="hz-brand is-hidden-tablet">
            <span class="hz-brand-mark"><i class="fa-solid fa-k"></i></span>
        </a>

        <div class="hz-topbar-search is-hidden-mobile">
            <div class="field">
                <p class="control has-icons-left">
                    <input class="input" type="search" placeholder="Buscar" aria-label="Buscar">
                    <span class="icon is-left"><i class="fa-solid fa-magnifying-glass"></i></span>
                </p>
            </div>
        </div>

    </div>

    <div class="is-flex is-align-items-center" style="gap: .4rem;">

        <button class="hz-icon-button is-hidden-mobile" type="button" aria-label="Notificaciones">
            <i class="fa-regular fa-bell fa-lg"></i>
            <span class="hz-badge-dot"></span>
        </button>

        <div class="hz-dropdown-wrap">
            <button class="hz-icon-button" type="button" data-dropdown-toggle="#hz-profile-menu"
                aria-expanded="false" aria-label="Perfil">
                <span class="hz-avatar hz-avatar-wrap" title="<?= esc(session('administrator')->name) ?>">
                    <?= \App\Helpers\Avatar::get(session('administrator')->name . ' ' . session('administrator')->surname, 88) ?>
                </span>
            </button>
            <div class="hz-dropdown" id="hz-profile-menu">
                <div class="hz-dropdown-head">
                    <span class="hz-avatar hz-avatar-wrap is-small">
                        <?= \App\Helpers\Avatar::get(session('administrator')->name . ' ' . session('administrator')->surname, 88) ?>
                    </span>
                    <span>
                        <strong class="is-block" style="font-size:.85rem;"><?= esc(session('administrator')->name) ?></strong>
                        <small class="is-block has-text-grey"><?= esc(session('administrator')->email) ?></small>
                    </span>
                </div>
                <div class="hz-dropdown-divider"></div>
                <a class="hz-dropdown-item" href="<?= base_url('profile/') ?>"><i class="fa-regular fa-user"></i> Mi perfil</a>
                <a class="hz-dropdown-item" onclick="javascript:testEmail()"><i class="fa-regular fa-user"></i> Probar Email</a>
                <a class="hz-dropdown-item" href="<?= base_url('logout/') ?>"><i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar sesión</a>
            </div>
        </div>

    </div>

</header>