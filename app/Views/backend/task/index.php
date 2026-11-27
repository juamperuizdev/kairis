<?php
/**
 * Listado de Tareas. Datos de ejemplo para la maquetación; al cablear
 * el controlador se sustituyen por los resultados del modelo.
 */
$title = 'Tareas';
$page  = 'task';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title">Tareas</h1>
        <p class="hz-page-subtitle">Gestión de tareas de Kairis</p>
    </div>
</section>

<form id="form-busqueda" class="hz-form-box" method="post" action="#">
    <div class="hz-filter-grid">
        <div class="field">
            <label class="hz-field-label" for="f-title">Título</label>
            <input class="input" id="f-title" type="text" name="title" placeholder="Título">
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-type">Tipo</label>
            <div class="select is-fullwidth">
                <select id="f-type" name="type">
                <option value="TASK">Task</option>
                <option value="INCIDENT">Incident</option>
                <option value="MAINTENANCE">Maintenance</option>
                <option value="IMPROVEMENT">Improvement</option>
                <option value="OTHER">Other</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-priority">Prioridad</label>
            <div class="select is-fullwidth">
                <select id="f-priority" name="priority">
                <option value="LOW">Low</option>
                <option value="MEDIUM">Medium</option>
                <option value="HIGH">High</option>
                <option value="CRITICAL">Critical</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-status">Estado</label>
            <div class="select is-fullwidth">
                <select id="f-status" name="status">
                <option value="PENDING">Pending</option>
                <option value="PROCESS">Process</option>
                <option value="FINISHED">Finished</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-orderBy">Ordenar por</label>
            <div class="select is-fullwidth">
                <select id="f-orderBy" name="orderBy">
                <option value="title">Título</option>
                <option value="priority">Prioridad</option>
                <option value="id">ID</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-orderSort">Sentido</label>
            <div class="select is-fullwidth">
                <select id="f-orderSort" name="orderSort">
                <option value="ASC">Ascendente</option>
                <option value="DESC">Descendente</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-registros">Registros</label>
            <div class="select is-fullwidth">
                <select id="f-registros" name="registros">
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="250">250</option>
                </select>
            </div>
        </div>
    </div>
    <div class="buttons mt-4">
        <button class="button is-primary" type="button" title="Búsqueda de demostración">
            <i class="fa-solid fa-magnifying-glass mr-2"></i>Buscar
        </button>
        <button class="button is-light" type="reset">Restablecer</button>
    </div>
</form>

<article class="hz-card is-flush">
    <div class="hz-table-tools">
        <h2 class="hz-card-title">Tareas <span class="hz-tag is-muted ml-2">3</span></h2>
        <div class="buttons">
            <button class="button is-light is-danger" type="button" title="Acción de demostración">
                <i class="fa-regular fa-trash-can mr-2"></i>Eliminar selección
            </button>
            <a class="button is-primary" href="<?= base_url('admin/task/new') ?>">
                <i class="fa-solid fa-plus mr-2"></i>Nuevo Tarea
            </a>
        </div>
    </div>
    <div class="table-container">
        <table class="table is-fullwidth is-striped is-hoverable is-vcentered hz-table">
            <thead>
                <tr>
                    <th><input type="checkbox" name="selectAll" aria-label="Seleccionar todo"></th>
                        <th>Tarea</th>
                        <th>Proyecto</th>
                        <th>Tipo</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Minutos</th>
                    <th class="has-text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                    <tr><td><input type="checkbox" name="id[]" value="1" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/task/1/form') ?></td>
                        <td><?= esc('Rediseño portal DermaQSD') ?></td>
                        <td><span class="hz-tag is-primary">TASK</span></td>
                        <td><span class="hz-tag is-warning">HIGH</span></td>
                        <td><span class="hz-tag is-info">PROCESS</span></td>
                        <td><?= esc('120') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/task/1/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="2" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/task/2/form') ?></td>
                        <td><?= esc('Backend Kairis CRM') ?></td>
                        <td><span class="hz-tag is-warning">MAINTENANCE</span></td>
                        <td><span class="hz-tag is-info">MEDIUM</span></td>
                        <td><span class="hz-tag is-warning">PENDING</span></td>
                        <td><?= esc('45') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/task/2/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="3" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/task/3/form') ?></td>
                        <td><?= esc('Migración servidores') ?></td>
                        <td><span class="hz-tag is-info">IMPROVEMENT</span></td>
                        <td><span class="hz-tag is-danger">CRITICAL</span></td>
                        <td><span class="hz-tag is-success">FINISHED</span></td>
                        <td><?= esc('240') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/task/3/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
            </tbody>
        </table>
    </div>
    <div class="hz-table-footer">
        <span>Mostrando 3 de 36 registros</span>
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
