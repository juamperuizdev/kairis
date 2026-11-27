<?php
/**
 * Listado de Proyectos. Datos de ejemplo para la maquetación; al cablear
 * el controlador se sustituyen por los resultados del modelo.
 */
$title = 'Proyectos';
$page  = 'project';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title">Proyectos</h1>
        <p class="hz-page-subtitle">Gestión de proyectos de Kairis</p>
    </div>
</section>

<form id="form-busqueda" class="hz-form-box" method="post" action="#">
    <div class="hz-filter-grid">
        <div class="field">
            <label class="hz-field-label" for="f-title">Título</label>
            <input class="input" id="f-title" type="text" name="title" placeholder="Título">
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-id_client">Cliente</label>
            <div class="select is-fullwidth">
                <select id="f-id_client" name="id_client">
                <option value="1">Sulime Diseño de Soluciones</option>
                <option value="2">DermaQSalud Digital</option>
                <option value="3">Arfillo</option>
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
                <option value="PAID">Paid</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-orderBy">Ordenar por</label>
            <div class="select is-fullwidth">
                <select id="f-orderBy" name="orderBy">
                <option value="title">Título</option>
                <option value="status">Estado</option>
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
        <h2 class="hz-card-title">Proyectos <span class="hz-tag is-muted ml-2">3</span></h2>
        <div class="buttons">
            <button class="button is-light is-danger" type="button" title="Acción de demostración">
                <i class="fa-regular fa-trash-can mr-2"></i>Eliminar selección
            </button>
            <a class="button is-primary" href="<?= base_url('admin/project/new') ?>">
                <i class="fa-solid fa-plus mr-2"></i>Nuevo Proyecto
            </a>
        </div>
    </div>
    <div class="table-container">
        <table class="table is-fullwidth is-striped is-hoverable is-vcentered hz-table">
            <thead>
                <tr>
                    <th><input type="checkbox" name="selectAll" aria-label="Seleccionar todo"></th>
                        <th>Proyecto</th>
                        <th>Cliente</th>
                        <th>Estado</th>
                        <th>Progreso</th>
                        <th>Presupuesto</th>
                        <th>Inicio</th>
                    <th class="has-text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                    <tr><td><input type="checkbox" name="id[]" value="1" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/project/1/form') ?></td>
                        <td><?= esc('DermaQSalud Digital') ?></td>
                        <td><span class="hz-tag is-info">PROCESS</span></td>
                        <td><div class="is-flex is-align-items-center" style="gap:.6rem;"><div class="hz-progress"><span style="width:72%"></span></div><small>72%</small></div></td>
                        <td>12.500,00 €</td>
                        <td><?= esc('01/10/2026') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/project/1/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="2" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/project/2/form') ?></td>
                        <td><?= esc('Kairis') ?></td>
                        <td><span class="hz-tag is-info">PROCESS</span></td>
                        <td><div class="is-flex is-align-items-center" style="gap:.6rem;"><div class="hz-progress"><span style="width:45%"></span></div><small>45%</small></div></td>
                        <td>18.000,00 €</td>
                        <td><?= esc('15/10/2026') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/project/2/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="3" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/project/3/form') ?></td>
                        <td><?= esc('Sulime') ?></td>
                        <td><span class="hz-tag is-warning">PENDING</span></td>
                        <td><div class="is-flex is-align-items-center" style="gap:.6rem;"><div class="hz-progress"><span style="width:20%"></span></div><small>20%</small></div></td>
                        <td>4.500,00 €</td>
                        <td><?= esc('02/11/2026') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/project/3/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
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
