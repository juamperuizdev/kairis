<?php
/**
 * Listado de Auditoría. Datos de ejemplo para la maquetación; al cablear
 * el controlador se sustituyen por los resultados del modelo.
 */
$title = 'Auditoría';
$page  = 'audit';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title">Auditoría</h1>
        <p class="hz-page-subtitle">Gestión de auditoría de Kairis</p>
    </div>
</section>

<form id="form-busqueda" class="hz-form-box" method="post" action="#">
    <div class="hz-filter-grid">
        <div class="field">
            <label class="hz-field-label" for="f-action">Acción</label>
            <input class="input" id="f-action" type="text" name="action" placeholder="Acción">
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-ip">IP</label>
            <input class="input" id="f-ip" type="text" name="ip" placeholder="IP">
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
            <label class="hz-field-label" for="f-orderBy">Ordenar por</label>
            <div class="select is-fullwidth">
                <select id="f-orderBy" name="orderBy">
                <option value="created_at">Fecha</option>
                <option value="action">Acción</option>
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
        <h2 class="hz-card-title">Auditoría <span class="hz-tag is-muted ml-2">3</span></h2>
        <div class="buttons">
            <button class="button is-light is-danger" type="button" title="Acción de demostración">
                <i class="fa-regular fa-trash-can mr-2"></i>Eliminar selección
            </button>
            <a class="button is-primary" href="<?= base_url('admin/audit/new') ?>">
                <i class="fa-solid fa-plus mr-2"></i>Nuevo Registro de auditoría
            </a>
        </div>
    </div>
    <div class="table-container">
        <table class="table is-fullwidth is-striped is-hoverable is-vcentered hz-table">
            <thead>
                <tr>
                    <th><input type="checkbox" name="selectAll" aria-label="Seleccionar todo"></th>
                        <th>Acción</th>
                        <th>Usuario</th>
                        <th>Cliente</th>
                        <th>IP</th>
                        <th>Fecha</th>
                    <th class="has-text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                    <tr><td><input type="checkbox" name="id[]" value="1" aria-label="Seleccionar"></td>
                        <td><?= esc('Inicio de sesión') ?></td>
                        <td><?= esc('Juampe Ruiz') ?></td>
                        <td><?= esc('—') ?></td>
                        <td><?= esc('88.12.45.90') ?></td>
                        <td><?= esc('27/11/2026 09:12') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/audit/1/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="2" aria-label="Seleccionar"></td>
                        <td><?= esc('Proyecto actualizado') ?></td>
                        <td><?= esc('Juampe Ruiz') ?></td>
                        <td><?= esc('DermaQSD') ?></td>
                        <td><?= esc('88.12.45.90') ?></td>
                        <td><?= esc('27/11/2026 10:34') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/audit/2/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="3" aria-label="Seleccionar"></td>
                        <td><?= esc('Cliente creado') ?></td>
                        <td><?= esc('María García') ?></td>
                        <td><?= esc('Arfillo') ?></td>
                        <td><?= esc('88.12.45.91') ?></td>
                        <td><?= esc('27/11/2026 11:05') ?></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/audit/3/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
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
