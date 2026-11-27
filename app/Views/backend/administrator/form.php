<?php
/**
 * Formulario de Administrador. Valores de ejemplo para la maquetación.
 */
$title = 'Editar administrador';
$page  = 'administrator';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title"><?= esc($title) ?></h1>
        <p class="hz-page-subtitle">Administradores · Kairis</p>
    </div>
    <a class="button is-light" href="<?= base_url('admin/administrator') ?>">
        <i class="fa-solid fa-arrow-left mr-2"></i>Volver al listado
    </a>
</section>

<form id="form-administrator" method="post" action="#">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="1">

    <div class="hz-form-box">
        <h2>Datos</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-name">Nombre</label>
                    <input class="input" id="fld-name" type="text" name="name" value="Juampe Ruiz">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-surname">Apellidos</label>
                    <input class="input" id="fld-surname" type="text" name="surname" value="Ruiz">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-phone">Teléfono</label>
                    <input class="input" id="fld-phone" type="tel" name="phone" value="600123456">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-email">Email</label>
                    <input class="input" id="fld-email" type="email" name="email" value="juampe@kairis.es">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-password">Contraseña</label>
                    <input class="input" id="fld-password" type="password" name="password" value="">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-role">Rol</label>
                    <div class="select is-fullwidth">
                        <select id="fld-role" name="role">
                        <option value="admin" selected>Admin</option>
                        <option value="editor">Editor</option>
                        <option value="viewer">Viewer</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="hz-form-box">
        <h2>Imagen</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-avatar">Avatar</label>
                    <div class="file has-name is-fullwidth">
                        <label class="file-label">
                            <input class="file-input" type="file" id="fld-avatar" name="avatar" onchange="attachmentName('avatar')">
                            <span class="file-cta"><span class="file-icon"><i class="fa-solid fa-upload"></i></span><span class="file-label">Elegir archivo</span></span>
                            <span class="file-name" id="attachment-avatar">Sin archivo seleccionado</span>
                        </label>
                    </div>
                    <div class="hz-image-preview hz-gradient is-flex is-align-items-center is-justify-content-center mt-3"><i class="fa-regular fa-image fa-2x"></i></div>
                </div>
            </div>

        </div>
    </div>

    <div class="hz-form-box">
        <h2>Acceso</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-status">Activo</label>
                    <label class="switch is-rounded">
                        <input type="checkbox" id="fld-status" name="status" value="1" checked>
                        <span class="check"></span>
                    </label>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-login_tries">Intentos de acceso</label>
                    <input class="input" id="fld-login_tries" type="text" value="0" readonly>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-login_last">Último acceso</label>
                    <input class="input" id="fld-login_last" type="text" value="27/11/2026 09:12" readonly>
                </div>
            </div>

        </div>
    </div>


    <div class="field is-grouped is-justify-content-flex-end">
        <button class="button is-primary" type="button" onclick="return false;"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</button>
        <a class="button is-light" href="<?= base_url('admin/administrator') ?>">Cancelar</a>
    </div>
</form>
