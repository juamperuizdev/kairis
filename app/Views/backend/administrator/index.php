<?php
/**
 * Listado de Administradores. Datos de ejemplo para la maquetación; al cablear
 * el controlador se sustituyen por los resultados del modelo.
 */
$title = 'Administradores';
$page  = 'administrator';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title">Administradores</h1>
        <p class="hz-page-subtitle">Gestión de administradores de Kairis</p>
    </div>
</section>

<form id="form-busqueda" class="hz-form-box" method="post" action="#">
    <div class="hz-filter-grid">
        <div class="field">
            <label class="hz-field-label" for="f-name">Nombre</label>
            <input class="input" id="f-name" type="text" name="name" placeholder="Nombre">
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-email">Email</label>
            <input class="input" id="f-email" type="text" name="email" placeholder="Email">
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-role">Rol</label>
            <div class="select is-fullwidth">
                <select id="f-role" name="role">
                <option value="admin">Admin</option>
                <option value="editor">Editor</option>
                <option value="viewer">Viewer</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-status">Estado</label>
            <div class="select is-fullwidth">
                <select id="f-status" name="status">
                <option value="1">Activado</option>
                <option value="0">Desactivado</option>
                </select>
            </div>
        </div>
        <div class="field">
            <label class="hz-field-label" for="f-orderBy">Ordenar por</label>
            <div class="select is-fullwidth">
                <select id="f-orderBy" name="orderBy">
                <option value="name">Nombre</option>
                <option value="email">Email</option>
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
        <h2 class="hz-card-title">Administradores <span class="hz-tag is-muted ml-2">3</span></h2>
        <div class="buttons">
            <button class="button is-light is-danger" type="button" title="Acción de demostración">
                <i class="fa-regular fa-trash-can mr-2"></i>Eliminar selección
            </button>
            <a class="button is-primary" href="<?= base_url('admin/administrator/new') ?>">
                <i class="fa-solid fa-plus mr-2"></i>Nuevo Administrador
            </a>
        </div>
    </div>
    <div class="table-container">
        <table class="table is-fullwidth is-striped is-hoverable is-vcentered hz-table">
            <thead>
                <tr>
                    <th><input type="checkbox" name="selectAll" aria-label="Seleccionar todo"></th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Rol</th>
                        <th>Estado</th>
                    <th class="has-text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                    <tr><td><input type="checkbox" name="id[]" value="1" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/administrator/1/form') ?></td>
                        <td><?= esc('juampe@kairis.es') ?></td>
                        <td><?= esc('600123456') ?></td>
                        <td><span class="hz-tag is-muted">ADMIN</span></td>
                        <td><label class="switch is-rounded"><input type="checkbox" name="status" value="1" checked onclick="return false;"><span class="check"></span></label></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/administrator/1/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="2" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/administrator/2/form') ?></td>
                        <td><?= esc('maria@kairis.es') ?></td>
                        <td><?= esc('600234567') ?></td>
                        <td><span class="hz-tag is-muted">EDITOR</span></td>
                        <td><label class="switch is-rounded"><input type="checkbox" name="status" value="1" checked onclick="return false;"><span class="check"></span></label></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/administrator/2/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
                    <tr><td><input type="checkbox" name="id[]" value="3" aria-label="Seleccionar"></td>
                        <td><?= base_url('admin/administrator/3/form') ?></td>
                        <td><?= esc('pedro@kairis.es') ?></td>
                        <td><?= esc('600345678') ?></td>
                        <td><span class="hz-tag is-muted">VIEWER</span></td>
                        <td><label class="switch is-rounded"><input type="checkbox" name="status" value="1" onclick="return false;"><span class="check"></span></label></td>
                        <td class="has-text-right"><a class="hz-action" href="<?= base_url('admin/administrator/3/form') ?>" aria-label="Editar"><i class="fa-regular fa-pen-to-square"></i></a> <button class="hz-action is-danger" type="button" aria-label="Eliminar" onclick="return false;"><i class="fa-regular fa-trash-can"></i></button></td></tr>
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
