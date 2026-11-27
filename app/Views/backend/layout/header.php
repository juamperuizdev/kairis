<!DOCTYPE html>
<html lang="es" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Panel de control' ?> · <?= getenv('app.siteName') ?></title>
    <?= view('scripts') ?>
</head>

<body>

    <?= view('backend/layout/top') ?>
    <?= view('backend/layout/sidebar') ?>

    <div class="hz-app">

        <div class="hz-overlay" aria-hidden="true"></div>

        <div class="hz-main">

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

            </main>
            