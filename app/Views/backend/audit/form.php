<?php
/**
 * Formulario de Registro de auditoría. Valores de ejemplo para la maquetación.
 */
$title = 'Detalle de auditoría';
$page  = 'audit';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title"><?= esc($title) ?></h1>
        <p class="hz-page-subtitle">Auditoría · Kairis</p>
    </div>
    <a class="button is-light" href="<?= base_url('admin/audit') ?>">
        <i class="fa-solid fa-arrow-left mr-2"></i>Volver al listado
    </a>
</section>

<form id="form-audit" method="post" action="#">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="1">

    <div class="hz-form-box">
        <h2>Detalle</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-action">Acción</label>
                    <input class="input" id="fld-action" type="text" value="Proyecto actualizado" readonly>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-id_administrator">Usuario</label>
                    <input class="input" id="fld-id_administrator" type="text" value="Juampe Ruiz" readonly>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-id_client">Cliente</label>
                    <input class="input" id="fld-id_client" type="text" value="DermaQSalud Digital" readonly>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-id_project">Proyecto</label>
                    <input class="input" id="fld-id_project" type="text" value="Rediseño portal DermaQSD" readonly>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-ip">IP</label>
                    <input class="input" id="fld-ip" type="text" value="88.12.45.90" readonly>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-user_agent">User agent</label>
                    <input class="input" id="fld-user_agent" type="text" value="Mozilla/5.0 (Windows NT 10.0; Win64; x64)" readonly>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-created_at">Fecha</label>
                    <input class="input" id="fld-created_at" type="text" value="27/11/2026 10:34" readonly>
                </div>
            </div>

        </div>
    </div>


    <div class="field is-grouped is-justify-content-flex-end">
        <a class="button is-light" href="<?= base_url('admin/audit') ?>"><i class="fa-solid fa-arrow-left mr-2"></i>Volver</a>
    </div>
</form>
