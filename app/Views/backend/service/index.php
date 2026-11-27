<?php
/**
 * Listado de Servicios. Datos de ejemplo para la maquetación; al cablear
 * el controlador se sustituyen por los resultados del modelo.
 */
$title = 'Servicios';
$page  = 'service';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title">Servicios</h1>
        <p class="hz-page-subtitle">Gestión de servicios de Kairis</p>
    </div>
</section>

<form id="form-busqueda" class="hz-form-box" method="post" action="#">
    <div class="hz-filter-grid">
        <div class="field">
            <label class="hz-field-label" for="f-name">Nombre</label>
            <input class="input" id="f-name" type="text" name="name" placeholder="Nombre">
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-type">Tipo</label>
            <div class="select is-fullwidth">
                <select id="f-type" name="type">
                <option value="DOMAIN">Domain</option>
                <option value="SERVER">Server</option>
                <option value="MAINTENANCE">Maintenance</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-status">Estado</label>
            <div class="select is-fullwidth">
                <select id="f-status" name="status">
                <option value="ACTIVE">Active</option>
                <option value="INACTIVE">Inactive</option>
                <option value="EXPIRED">Expired</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-billing_cycle">Ciclo</label>
            <div class="select is-fullwidth">
                <select id="f-billing_cycle" name="billing_cycle">
                <option value="MONTHLY">Monthly</option>
                <option value="BIMONTHLY">Bimonthly</option>
                <option value="ANNUAL">Annual</option>
                <option value="ONE_TIME">One Time</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-orderBy">Ordenar por</label>
            <div class="select is-fullwidth">
                <select id="f-orderBy" name="orderBy">
                <option value="name">Nombre</option>
                <option value="price">Precio</option>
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
        <h2 class="hz-card-title">Servicios <span class="hz-tag is-muted ml-2">3</span></h2>
        <div class="buttons">
            <button class="button is-light is-danger" type="button" title="Acción de demostración">
                <i class="fa-regular fa-trash-can mr-2"></i>Eliminar selección
            </button>
            <a class="button is-primary" href="<?= base_url('admin/service/new') ?>">
                <i class="fa-solid fa-plus mr-2"></i>Nuevo Servicio
            </a>
        </div>
    </div>
    <div class="table-container">
        <table class="table is-fullwidth is-striped is-hoverable is-vcentered hz-table">
            <thead>
                <tr>
                    <th><input type="checkbox" name="selectAll" aria-label="Seleccionar todo"></th>
                        <th>Servicio</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Precio</th>
                        <th>Ciclo</th>
                    <th class="has-text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                    <tr><td><input type="checkbox" name="id[]" value="1" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/service/1/form') ?></td>
                        <td><?= esc('Sulime') ?></td>
                        <td><span class="hz-tag is-primary">DOMAIN</span></td>
                        <td><span class="hz-tag is-success">ACTIVE</span></td>
                        <td>145,00 €</td>
                        <td><?= esc('ANNUAL') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/service/1/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="2" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/service/2/form') ?></td>
                        <td><?= esc('DermaQSD') ?></td>
                        <td><span class="hz-tag is-info">SERVER</span></td>
                        <td><span class="hz-tag is-success">ACTIVE</span></td>
                        <td>320,00 €</td>
                        <td><?= esc('MONTHLY') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/service/2/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="3" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/service/3/form') ?></td>
                        <td><?= esc('Arfillo') ?></td>
                        <td><span class="hz-tag is-warning">MAINTENANCE</span></td>
                        <td><span class="hz-tag is-danger">EXPIRED</span></td>
                        <td>89,00 €</td>
                        <td><?= esc('ANNUAL') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/service/3/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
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
