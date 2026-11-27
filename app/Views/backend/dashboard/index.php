<?php

/**
 * Dashboard de demostración: reproduce la composición de Horizon UI
 * (KPIs, gráficos, listas, calendario y tabla) usando sólo Bulma.
 * Todos los datos son de ejemplo y se sustituirán por datos reales.
 */

use App\Helpers\Avatar;

if (! function_exists('hz_chart_options')) {
    /**
     * Serializa opciones de ECharts para el atributo data-options.
     *
     * @param array $options
     * @return string
     */
    function hz_chart_options(array $options): string
    {
        return esc(json_encode($options, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_TAG | JSON_HEX_AMP), 'attr');
    }
}

$kpis = [
    ['label' => 'Renovaciones próximas', 'value' => '9',     'delta' => '-1,2 %',   'up' => false, 'icon' => 'fa-solid fa-arrows-rotate'],
];

$tasks = [
    ['title' => 'Revisar propuesta de DermaQSalud', 'done' => true,  'meta' => 'Hoy · 10:30'],
    ['title' => 'Renovar dominio sulime.net',       'done' => false, 'meta' => 'Mañana · 09:00'],
    ['title' => 'Cerrar sprint de facturación',    'done' => false, 'meta' => 'Viernes · 16:00'],
    ['title' => 'Actualizar servidor de staging',  'done' => false, 'meta' => 'Lunes · 12:00'],
];

$renewals = [
    ['name' => 'sulime.net',       'client' => 'Sulime',   'date' => '02/12/2026', 'amount' => '145,00 €'],
    ['name' => 'dermaqsd.com',     'client' => 'DermaQSD', 'date' => '08/12/2026', 'amount' => '89,00 €'],
    ['name' => 'kairis.es',        'client' => 'Kairis',   'date' => '15/12/2026', 'amount' => '62,00 €'],
    ['name' => ' hosting ded.',    'client' => 'Sulime',   'date' => '21/12/2026', 'amount' => '320,00 €'],
];

$featuredClients = [
    ['name' => 'Sulime Diseño de Soluciones', 'meta' => '12 proyectos'],
    ['name' => 'DermaQSalud Digital',        'meta' => '8 proyectos'],
    ['name' => 'Arfillo',                    'meta' => '4 proyectos'],
];

$projects = [
    ['id' => 12, 'name' => 'Rediseño portal DermaQSD', 'client' => 'DermaQSalud Digital', 'status' => 'En curso', 'class' => 'is-info',  'progress' => 72, 'date' => '28/11/2026'],
    ['id' => 11, 'name' => 'Backend Kairis CRM',       'client' => 'Kairis',              'status' => 'En curso', 'class' => 'is-info',  'progress' => 45, 'date' => '20/11/2026'],
    ['id' => 10, 'name' => 'Migración servidores',     'client' => 'Sulime',              'status' => 'Pendiente', 'class' => 'is-warning', 'progress' => 20, 'date' => '18/11/2026'],
    ['id' => 9,  'name' => 'Facturación electrónica',  'client' => 'Arfillo',             'status' => 'Pagado',   'class' => 'is-success', 'progress' => 100, 'date' => '12/11/2026'],
];

$activity = [
    ['title' => 'Nuevo proyecto creado', 'meta' => 'Rediseño portal DermaQSD · hace 12 min'],
    ['title' => 'Tarea completada',      'meta' => 'Revisar propuesta · hace 45 min'],
    ['title' => 'Renovación registrada', 'meta' => 'sulime.net · hace 2 h'],
    ['title' => 'Cliente actualizado',   'meta' => 'Arfillo · hace 5 h'],
];

$incomeChart = [
    'grid'    => ['left' => 8, 'right' => 8, 'top' => 24, 'bottom' => 0, 'containLabel' => true],
    'tooltip' => ['trigger' => 'axis'],
    'xAxis'   => [
        'type' => 'category',
        'boundaryGap' => false,
        'data' => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
        'axisLine' => ['show' => false],
        'axisTick' => ['show' => false],
        'axisLabel' => ['color' => '#8b97b8', 'fontSize' => 11],
    ],
    'yAxis' => [
        'type' => 'value',
        'splitLine' => ['lineStyle' => ['color' => '#eff4fb']],
        'axisLabel' => ['color' => '#8b97b8', 'fontSize' => 11],
    ],
    'series' => [[
        'name' => 'Ingresos',
        'type' => 'line',
        'smooth' => true,
        'symbol' => 'circle',
        'symbolSize' => 6,
        'data' => [22, 30, 26, 42, 35, 48],
        'lineStyle' => ['color' => '#4318ff', 'width' => 3],
        'itemStyle' => ['color' => '#4318ff'],
        'areaStyle' => [
            'color' => [
                'type' => 'linear',
                'x' => 0,
                'y' => 0,
                'x2' => 0,
                'y2' => 1,
                'colorStops' => [
                    ['offset' => 0, 'color' => 'rgba(67,24,255,.35)'],
                    ['offset' => 1, 'color' => 'rgba(67,24,255,0)'],
                ],
            ],
        ],
    ]],
];

$revenueChart = [
    'grid' => ['left' => 8, 'right' => 8, 'top' => 24, 'bottom' => 0, 'containLabel' => true],
    'tooltip' => ['trigger' => 'axis'],
    'xAxis' => [
        'type' => 'category',
        'data' => ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
        'axisLine' => ['show' => false],
        'axisTick' => ['show' => false],
        'axisLabel' => ['color' => '#8b97b8', 'fontSize' => 11],
    ],
    'yAxis' => [
        'type' => 'value',
        'splitLine' => ['lineStyle' => ['color' => '#eff4fb']],
        'axisLabel' => ['color' => '#8b97b8', 'fontSize' => 11],
    ],
    'series' => [[
        'type' => 'bar',
        'data' => [18, 32, 26, 40, 30, 12, 8],
        'barWidth' => '45%',
        'itemStyle' => ['color' => '#4318ff', 'borderRadius' => [6, 6, 0, 0]],
    ]],
];

$servicesChart = [
    'tooltip' => ['trigger' => 'item'],
    'series' => [[
        'type' => 'pie',
        'radius' => ['55%', '78%'],
        'center' => ['50%', '50%'],
        'label' => ['show' => false],
        'data' => [
            ['value' => 52, 'name' => 'Dominios',      'itemStyle' => ['color' => '#4318ff']],
            ['value' => 28, 'name' => 'Servidores',    'itemStyle' => ['color' => '#868cff']],
            ['value' => 20, 'name' => 'Mantenimiento', 'itemStyle' => ['color' => '#04befe']],
        ],
    ]],
];

$trafficChart = [
    'grid' => ['left' => 8, 'right' => 8, 'top' => 16, 'bottom' => 0, 'containLabel' => true],
    'tooltip' => ['trigger' => 'axis'],
    'xAxis' => [
        'type' => 'category',
        'data' => ['L', 'M', 'X', 'J', 'V', 'S', 'D'],
        'axisLine' => ['show' => false],
        'axisTick' => ['show' => false],
        'axisLabel' => ['color' => '#8b97b8', 'fontSize' => 11],
    ],
    'yAxis' => ['type' => 'value', 'show' => false],
    'series' => [[
        'type' => 'bar',
        'data' => [110, 80, 150, 100, 130, 160, 60],
        'barWidth' => '50%',
        'itemStyle' => [
            'borderRadius' => [6, 6, 0, 0],
            'color' => [
                'type' => 'linear',
                'x' => 0,
                'y' => 0,
                'x2' => 0,
                'y2' => 1,
                'colorStops' => [
                    ['offset' => 0, 'color' => '#6946ff'],
                    ['offset' => 1, 'color' => '#4318ff'],
                ],
            ],
        ],
    ]],
];
?>

<div class="columns is-variable is-3 is-multiline">

    <div class="column is-12-mobile is-6-tablet is-4-desktop is-2-widescreen">
        <article class="hz-card hz-kpi">
            <span class="hz-kpi-label"><i class="fa-solid fa-building mr-2 has-text-primary"></i>Clientes</span>
            <span class="hz-kpi-value"><?= $totalClients ?? 0 ?></span>
        </article>
    </div>

    <div class="column is-12-mobile is-6-tablet is-4-desktop is-2-widescreen">
        <article class="hz-card hz-kpi">
            <span class="hz-kpi-label"><i class="fa-solid fa-diagram-project mr-2 has-text-primary"></i>Proyectos</span>
            <span class="hz-kpi-value"><?= $totalProjects ?? 0 ?></span>
        </article>
    </div>

    <div class="column is-12-mobile is-6-tablet is-4-desktop is-2-widescreen">
        <article class="hz-card hz-kpi">
            <span class="hz-kpi-label"><i class="fa-solid fa-list-check mr-2 has-text-primary"></i>Tareas pendientes</span>
            <span class="hz-kpi-value"><?= $pendingTasks ?? 0 ?></span>
        </article>
    </div>

    <div class="column is-12-mobile is-6-tablet is-4-desktop is-2-widescreen">
        <article class="hz-card hz-kpi">
            <span class="hz-kpi-label"><i class="fa-solid fa-euro-sign mr-2 has-text-primary"></i>Ingresos del año</span>
            <span class="hz-kpi-value"><?= $annualIncome ?? 0 ?></span>
        </article>
    </div>

    <div class="column is-12-mobile is-6-tablet is-4-desktop is-2-widescreen">
        <article class="hz-card hz-kpi">
            <span class="hz-kpi-label"><i class="fa-regular fa-clock mr-2 has-text-primary"></i>Horas registradas</span>
            <span class="hz-kpi-value"><?= $totalHours ?? 0 ?></span>
        </article>
    </div>

    <div class="column is-12-mobile is-6-tablet is-4-desktop is-2-widescreen">
        <article class="hz-card hz-kpi">
            <span class="hz-kpi-label"><i class="fa-solid fa-arrows-rotate mr-2 has-text-primary"></i>Próximas renovaciones</span>
            <span class="hz-kpi-value"><?= $totalRenewals ?? 0 ?></span>
        </article>
    </div>

</div>

<div class="columns is-variable is-3 is-multiline">
    <div class="column is-12-tablet is-6-widescreen">
        <article class="hz-card">
            <div class="hz-card-head">
                <div>
                    <h2 class="hz-card-title">Ingresos del mes</h2>
                    <span class="hz-card-subtitle">Enero – junio 2026</span>
                </div>
                <span class="hz-tag is-primary"><i class="fa-solid fa-chart-line"></i> Área</span>
            </div>
            <div class="is-flex is-align-items-flex-end is-justify-content-space-between mb-3">
                <div>
                    <div class="hz-stat-value">37,5 K €</div>
                    <div class="hz-stat-label">Total ingresado</div>
                </div>
                <div class="has-text-right">
                    <span class="hz-delta-up is-block"><i class="fa-solid fa-arrow-up"></i> +2,45 %</span>
                    <small class="has-text-grey">Dentro de objetivo</small>
                </div>
            </div>
            <div class="hz-chart is-tall" data-chart data-options="<?= hz_chart_options($incomeChart) ?>"></div>
        </article>
    </div>

    <div class="column is-12-tablet is-6-widescreen">
        <article class="hz-card">
            <div class="hz-card-head">
                <div>
                    <h2 class="hz-card-title">Ingresos semanales</h2>
                    <span class="hz-card-subtitle">Distribución por día</span>
                </div>
                <span class="hz-tag is-info"><i class="fa-solid fa-chart-column"></i> Barras</span>
            </div>
            <div class="hz-chart is-tall" data-chart data-options="<?= hz_chart_options($revenueChart) ?>"></div>
        </article>
    </div>

    <div class="column is-12-tablet is-4-desktop is-3-widescreen">
        <article class="hz-card">
            <div class="hz-card-head">
                <h2 class="hz-card-title">Tareas</h2>
                <a class="hz-icon-button" href="<?= base_url('admin/task') ?>" aria-label="Ver todas las tareas">
                    <i class="fa-solid fa-ellipsis"></i>
                </a>
            </div>
            <?php foreach ($tasks as $task): ?>
                <div class="hz-list-row">
                    <label class="is-flex is-align-items-center" style="gap:.7rem;">
                        <input type="checkbox" <?= $task['done'] ? 'checked' : '' ?>>
                        <span>
                            <span class="hz-list-title <?= $task['done'] ? 'is-line-through has-text-grey' : '' ?>"><?= esc($task['title']) ?></span>
                            <span class="hz-list-meta is-block"><?= esc($task['meta']) ?></span>
                        </span>
                    </label>
                </div>
            <?php endforeach ?>
        </article>
    </div>

    <div class="column is-12-tablet is-4-desktop is-3-widescreen">
        <article class="hz-card">
            <div class="hz-card-head">
                <div>
                    <span class="hz-card-subtitle">Tráfico diario</span>
                    <div class="hz-stat-value">2.579 <span class="hz-stat-label">visitas</span></div>
                </div>
                <span class="hz-delta-up"><i class="fa-solid fa-arrow-up"></i> +2,45 %</span>
            </div>
            <div class="hz-chart is-small" data-chart data-options="<?= hz_chart_options($trafficChart) ?>"></div>
        </article>
    </div>

    <div class="column is-12-tablet is-4-desktop is-3-widescreen">
        <article class="hz-card">
            <div class="hz-card-head">
                <h2 class="hz-card-title">Distribución de servicios</h2>
                <div class="select is-small">
                    <select aria-label="Periodo">
                        <option>Mensual</option>
                        <option>Anual</option>
                    </select>
                </div>
            </div>
            <div class="hz-chart is-small" data-chart data-options="<?= hz_chart_options($servicesChart) ?>"></div>
            <div class="is-flex is-justify-content-space-around" style="font-size:.75rem;">
                <span><i class="fa-solid fa-circle has-text-primary mr-1"></i>Dominios 52 %</span>
                <span><i class="fa-solid fa-circle mr-1" style="color:#868cff"></i>Servidores 28 %</span>
                <span><i class="fa-solid fa-circle mr-1" style="color:#04befe"></i>Mant. 20 %</span>
            </div>
        </article>
    </div>

    <div class="column is-12-tablet is-4-desktop is-3-widescreen">
        <article class="hz-card">
            <div class="hz-card-head">
                <h2 class="hz-card-title">Renovaciones próximas</h2>
                <a class="hz-icon-button" href="<?= base_url('admin/renewal') ?>" aria-label="Ver renovaciones">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
            <?php foreach ($renewals as $renewal): ?>
                <div class="hz-list-row">
                    <span>
                        <span class="hz-list-title"><?= esc(ltrim($renewal['name'])) ?></span>
                        <span class="hz-list-meta is-block"><?= esc($renewal['client']) ?> · <?= esc($renewal['date']) ?></span>
                    </span>
                    <span class="hz-tag is-warning"><?= esc($renewal['amount']) ?></span>
                </div>
            <?php endforeach ?>
        </article>
    </div>

    <div class="column is-12-tablet is-6-desktop is-4-widescreen">
        <article class="hz-card">
            <div class="hz-card-head">
                <h2 class="hz-card-title">Clientes destacados</h2>
                <a class="hz-icon-button" href="<?= base_url('admin/client') ?>" aria-label="Ver clientes">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
            <?php foreach ($featuredClients as $client): ?>
                <div class="hz-list-row">
                    <span class="is-flex is-align-items-center" style="gap:.8rem;">
                        <span class="hz-avatar hz-avatar-wrap is-small"><?= Avatar::get(urlencode($client['name']), 88) ?></span>
                        <span>
                            <span class="hz-list-title is-block"><?= esc($client['name']) ?></span>
                            <span class="hz-list-meta"><?= esc($client['meta']) ?></span>
                        </span>
                    </span>
                    <a class="hz-action" href="<?= base_url('admin/client') ?>" aria-label="Abrir cliente"><i class="fa-solid fa-chevron-right"></i></a>
                </div>
            <?php endforeach ?>
        </article>
    </div>

    <div class="column is-12-tablet is-6-desktop is-4-widescreen">
        <article class="hz-card">
            <div class="hz-card-head">
                <h2 class="hz-card-title">Actividad reciente</h2>
                <span class="hz-tag is-muted">Hoy</span>
            </div>
            <div class="hz-timeline">
                <?php foreach ($activity as $event): ?>
                    <div class="hz-timeline-item">
                        <span class="hz-list-title is-block"><?= esc($event['title']) ?></span>
                        <span class="hz-list-meta"><?= esc($event['meta']) ?></span>
                    </div>
                <?php endforeach ?>
            </div>
        </article>
    </div>

    <div class="column is-12-tablet is-4-widescreen">
        <article class="hz-card">
            <div class="hz-card-head">
                <h2 class="hz-card-title">Calendario</h2>
                <span class="hz-card-subtitle">Noviembre 2026</span>
            </div>
            <div class="hz-calendar-head mb-2">
                <span>L</span><span>M</span><span>X</span><span>J</span><span>V</span><span>S</span><span>D</span>
            </div>
            <div class="hz-calendar">
                <?php for ($day = 1; $day <= 30; $day++): ?>
                    <?php
                    $class = '';
                    if ($day === 27) {
                        $class = 'is-selected';
                    } elseif (in_array($day, [4, 12, 19], true)) {
                        $class = 'is-event';
                    }
                    ?>
                    <span class="<?= $class ?>"><?= $day ?></span>
                <?php endfor ?>
            </div>
        </article>
    </div>

    <div class="column is-12">
        <article class="hz-card is-flush">
            <div class="hz-table-tools">
                <h2 class="hz-card-title">Proyectos recientes</h2>
                <div class="field">
                    <p class="control has-icons-left">
                        <input class="input" type="search" placeholder="Buscar proyecto" aria-label="Buscar proyecto">
                        <span class="icon is-left"><i class="fa-solid fa-magnifying-glass"></i></span>
                    </p>
                </div>
            </div>
            <div class="table-container">
                <table class="table is-fullwidth is-vcentered hz-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Proyecto</th>
                            <th>Cliente</th>
                            <th>Estado</th>
                            <th>Progreso</th>
                            <th>Fecha</th>
                            <th class="has-text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $project): ?>
                            <tr>
                                <td><strong>#<?= (int) $project['id'] ?></strong></td>
                                <td><strong><?= esc($project['name']) ?></strong></td>
                                <td><?= esc($project['client']) ?></td>
                                <td><span class="hz-tag <?= esc($project['class']) ?>"><?= esc($project['status']) ?></span></td>
                                <td>
                                    <div class="is-flex is-align-items-center" style="gap:.6rem;">
                                        <div class="hz-progress"><span style="width:<?= (int) $project['progress'] ?>%"></span></div>
                                        <small><?= (int) $project['progress'] ?>%</small>
                                    </div>
                                </td>
                                <td><?= esc($project['date']) ?></td>
                                <td class="has-text-right">
                                    <a class="hz-action" href="<?= base_url('admin/project/' . $project['id'] . '/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a>
                                    <a class="hz-action is-danger" href="#" aria-label="Eliminar"><i class="fa-regular fa-trash-can"></i></a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="hz-table-footer">
                <span>Mostrando 4 de 32 proyectos</span>
                <nav class="pagination is-small" aria-label="Paginación">
                    <a class="pagination-previous" href="#">Anterior</a>
                    <a class="pagination-next" href="#">Siguiente</a>
                    <ul class="pagination-list">
                        <li><a class="pagination-link is-current" href="#">1</a></li>
                        <li><a class="pagination-link" href="#">2</a></li>
                        <li><a class="pagination-link" href="#">3</a></li>
                    </ul>
                </nav>
            </div>
        </article>
    </div>
</div>