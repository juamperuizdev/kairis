<?php
/**
 * Cabecera del backend: abre el documento y toda la estructura del layout.
 *
 * Se utiliza por concatenación: header.php + vista de página + footer.php.
 * Por este motivo este archivo abre <main class="hz-content"> y NO lo cierra;
 * footer.php se encarga de cerrarlo. Así cualquier vista inyectada entre
 * ambos queda dentro del area de contenido y respeta sus márgenes.
 */
$breadcrumb = $breadcrumb ?? [];
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Panel de control' ?> · <?= getenv('app.siteName') ?></title>
    <?= view('scripts') ?>
</head>

<body>

    <div class="hz-app">

        <?= view('backend/layout/sidebar', $data ?? []) ?>
        <div class="hz-overlay" aria-hidden="true"></div>

        <div class="hz-main">

            <?= view('backend/layout/top', $data ?? []) ?>

            <main class="hz-content">

                <?php if (! empty($breadcrumb)): ?>
                    <nav class="breadcrumb hz-breadcrumb" aria-label="breadcrumbs">
                        <ul>
                            <?php foreach ($breadcrumb as $item): ?>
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
