<?php
/**
 * Layout principal del backend de Kairis (adaptación de Horizon UI a Bulma).
 *
 * Variables esperadas en $data:
 *  - title       Título de la página.
 *  - page        Clave del elemento activo del menú.
 *  - contentView Vista PHP que se renderiza dentro del contenido.
 *  - breadcrumb  Array de ['label' => ..., 'url' => ...]; sin url = activo.
 *  - administrator Array con name, email y role.
 */
$data = $data ?? [];
$data = array_merge([
    'title'         => 'Panel de control',
    'page'          => 'dashboard',
    'contentView'   => 'backend/admin/dashboard/index',
    'breadcrumb'    => [],
    'administrator' => [
        'name'  => 'Juampe Ruiz',
        'email' => 'juampe@kairis.es',
        'role'  => 'Administrador',
    ],
], $data);
?>

    <div class="hz-app">
        <?= view('backend/admin/layout/sidebar', $data) ?>
        <div class="hz-overlay" aria-hidden="true"></div>

        <div class="hz-main">
            <?= view('backend/admin/layout/header', $data) ?>

            <main class="hz-content">
                <?php if (! empty($data['breadcrumb'])): ?>
                    <nav class="breadcrumb hz-breadcrumb" aria-label="breadcrumbs">
                        <ul>
                            <?php foreach ($data['breadcrumb'] as $item): ?>
                                <li<?= empty($item['url']) ? ' class="is-active"' : '' ?>>
                                    <?php if (! empty($item['url'])): ?>
                                        <a href="<?= esc($item['url']) ?>"><?= esc($item['label']) ?></a>
                                    <?php else: ?>
                                        <span aria-current="page"><?= esc($item['label']) ?></span>
                                    <?php endif ?>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    </nav>
                <?php endif ?>

                <?= view($data['contentView'], $data) ?>
            </main>

            <?= view('backend/admin/layout/footer', $data) ?>
        </div>
    </div>

    <?= view('loader', $data) ?>
</body>
</html>
