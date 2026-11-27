<?php
/**
 * Formulario de Contacto. Valores de ejemplo para la maquetación.
 */
$title = 'Editar contacto';
$page  = 'contact';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title"><?= esc($title) ?></h1>
        <p class="hz-page-subtitle">Contactos · Kairis</p>
    </div>
    <a class="button is-light" href="<?= base_url('admin/contact') ?>">
        <i class="fa-solid fa-arrow-left mr-2"></i>Volver al listado
    </a>
</section>

<form id="form-contact" method="post" action="#">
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
                    <label class="hz-field-label" for="fld-id_client">Cliente</label>
                    <div class="select is-fullwidth">
                        <select id="fld-id_client" name="id_client">
                        <option value="1" selected>Sulime Diseño de Soluciones</option>
                        <option value="2">DermaQSalud Digital</option>
                        <option value="3">Arfillo</option>
                        </select>
                    </div>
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
                    <input class="input" id="fld-email" type="email" name="email" value="juampe@sulime.net">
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
                    <textarea class="textarea trumbowyg" id="fld-notes_md" name="notes_md" rows="4">Contacto principal para facturación.</textarea>
                </div>
            </div>

        </div>
    </div>


    <div class="field is-grouped is-justify-content-flex-end">
        <button class="button is-primary" type="button" onclick="return false;"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</button>
        <a class="button is-light" href="<?= base_url('admin/contact') ?>">Cancelar</a>
    </div>
</form>
