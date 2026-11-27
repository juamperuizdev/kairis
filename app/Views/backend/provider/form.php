<?php
/**
 * Formulario de Proveedor. Valores de ejemplo para la maquetación.
 */
$title = 'Editar proveedor';
$page  = 'provider';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title"><?= esc($title) ?></h1>
        <p class="hz-page-subtitle">Proveedores · Kairis</p>
    </div>
    <a class="button is-light" href="<?= base_url('admin/provider') ?>">
        <i class="fa-solid fa-arrow-left mr-2"></i>Volver al listado
    </a>
</section>

<form id="form-provider" method="post" action="#">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="1">

    <div class="hz-form-box">
        <h2>Datos</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-name">Nombre</label>
                    <input class="input" id="fld-name" type="text" name="name" value="Clouding">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-website">Web</label>
                    <input class="input" id="fld-website" type="url" name="website" value="https://clouding.io">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-two_factor_enabled">Doble factor activado</label>
                    <label class="switch is-rounded">
                        <input type="checkbox" id="fld-two_factor_enabled" name="two_factor_enabled" value="1" checked>
                        <span class="check"></span>
                    </label>
                </div>
            </div>

            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label" for="fld-description">Descripción</label>
                    <textarea class="textarea" id="fld-description" name="description" rows="4">Hosting VPS y servicios cloud.</textarea>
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


    <div class="field is-grouped is-justify-content-flex-end">
        <button class="button is-primary" type="button" onclick="return false;"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</button>
        <a class="button is-light" href="<?= base_url('admin/provider') ?>">Cancelar</a>
    </div>
</form>
