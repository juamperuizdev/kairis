<?php
/**
 * Formulario de Cliente. Valores de ejemplo para la maquetación.
 */
$title = 'Editar cliente';
$page  = 'client';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title"><?= esc($title) ?></h1>
        <p class="hz-page-subtitle">Clientes · Kairis</p>
    </div>
    <a class="button is-light" href="<?= base_url('admin/client') ?>">
        <i class="fa-solid fa-arrow-left mr-2"></i>Volver al listado
    </a>
</section>

<form id="form-client" method="post" action="#">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="1">

    <div class="hz-form-box">
        <h2>Datos</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-name">Nombre</label>
                    <input class="input" id="fld-name" type="text" name="name" value="Sulime Diseño de Soluciones">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-legal_name">Razón social</label>
                    <input class="input" id="fld-legal_name" type="text" name="legal_name" value="Sulime Diseño de Soluciones S.L.">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-vat_number">NIF/CIF</label>
                    <input class="input" id="fld-vat_number" type="text" name="vat_number" value="B12345678">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-id_administrator">Administrador</label>
                    <div class="select is-fullwidth">
                        <select id="fld-id_administrator" name="id_administrator">
                        <option value="1" selected>Juampe Ruiz</option>
                        <option value="2">María García</option>
                        <option value="3">Pedro López</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-phone">Teléfono</label>
                    <input class="input" id="fld-phone" type="tel" name="phone" value="954123456">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-email">Email</label>
                    <input class="input" id="fld-email" type="email" name="email" value="hola@sulime.net">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-website">Web</label>
                    <input class="input" id="fld-website" type="url" name="website" value="https://sulime.net">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-address">Dirección</label>
                    <input class="input" id="fld-address" type="text" name="address" value="C/ Alcalá 12">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-location">Localidad</label>
                    <input class="input" id="fld-location" type="text" name="location" value="Sevilla">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-state">Provincia</label>
                    <input class="input" id="fld-state" type="text" name="state" value="Sevilla">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-zip">Código postal</label>
                    <input class="input" id="fld-zip" type="text" name="zip" value="41010">
                </div>
            </div>

        </div>
    </div>

    <div class="hz-form-box">
        <h2>Imagen</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-image">Logotipo</label>
                    <div class="file has-name is-fullwidth">
                        <label class="file-label">
                            <input class="file-input" type="file" id="fld-image" name="image" onchange="attachmentName('image')">
                            <span class="file-cta"><span class="file-icon"><i class="fa-solid fa-upload"></i></span><span class="file-label">Elegir archivo</span></span>
                            <span class="file-name" id="attachment-image">Sin archivo seleccionado</span>
                        </label>
                    </div>
                    <div class="hz-image-preview hz-gradient is-flex is-align-items-center is-justify-content-center mt-3"><i class="fa-regular fa-image fa-2x"></i></div>
                </div>
            </div>

        </div>
    </div>

    <div class="hz-form-box">
        <h2>Notas</h2>
        <div class="columns is-multiline">
            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label" for="fld-notes_md">Notas internas</label>
                    <textarea class="textarea trumbowyg" id="fld-notes_md" name="notes_md" rows="4">Cliente prioritario. Renovaciones en diciembre.</textarea>
                </div>
            </div>

        </div>
    </div>

    <div class="hz-form-box">
        <h2>Estado</h2>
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

        </div>
    </div>


    <div class="field is-grouped is-justify-content-flex-end">
        <button class="button is-primary" type="button" onclick="return false;"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</button>
        <a class="button is-light" href="<?= base_url('admin/client') ?>">Cancelar</a>
    </div>
</form>
