<?php
/**
 * Formulario de Servicio. Valores de ejemplo para la maquetación.
 */
$title = 'Editar servicio';
$page  = 'service';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title"><?= esc($title) ?></h1>
        <p class="hz-page-subtitle">Servicios · Kairis</p>
    </div>
    <a class="button is-light" href="<?= base_url('admin/service') ?>">
        <i class="fa-solid fa-arrow-left mr-2"></i>Volver al listado
    </a>
</section>

<form id="form-service" method="post" action="#">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="1">

    <div class="hz-form-box">
        <h2>Datos</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-name">Nombre</label>
                    <input class="input" id="fld-name" type="text" name="name" value="Dominio sulime.net">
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
                    <label class="hz-field-label" for="fld-id_project">Proyecto</label>
                    <div class="select is-fullwidth">
                        <select id="fld-id_project" name="id_project">
                        <option value="1">Rediseño portal DermaQSD</option>
                        <option value="2">Backend Kairis CRM</option>
                        <option value="3" selected>Migración servidores</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-id_provider">Proveedor</label>
                    <div class="select is-fullwidth">
                        <select id="fld-id_provider" name="id_provider">
                        <option value="1">Clouding</option>
                        <option value="2" selected>Arsys</option>
                        <option value="3">OVH</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-type">Tipo</label>
                    <div class="select is-fullwidth">
                        <select id="fld-type" name="type">
                        <option value="DOMAIN" selected>Domain</option>
                        <option value="SERVER">Server</option>
                        <option value="MAINTENANCE">Maintenance</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-status">Estado</label>
                    <div class="select is-fullwidth">
                        <select id="fld-status" name="status">
                        <option value="ACTIVE" selected>Active</option>
                        <option value="INACTIVE">Inactive</option>
                        <option value="EXPIRED">Expired</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-price">Precio</label>
                    <input class="input" id="fld-price" type="number" name="price" value="145.00">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-billing_cycle">Ciclo de facturación</label>
                    <div class="select is-fullwidth">
                        <select id="fld-billing_cycle" name="billing_cycle">
                        <option value="MONTHLY">Monthly</option>
                        <option value="BIMONTHLY">Bimonthly</option>
                        <option value="ANNUAL" selected>Annual</option>
                        <option value="ONE_TIME">One Time</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-auto_renew_enabled">Autorenovación</label>
                    <label class="switch is-rounded">
                        <input type="checkbox" id="fld-auto_renew_enabled" name="auto_renew_enabled" value="1" checked>
                        <span class="check"></span>
                    </label>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-renew_alert">Alerta de renovación</label>
                    <label class="switch is-rounded">
                        <input type="checkbox" id="fld-renew_alert" name="renew_alert" value="1" checked>
                        <span class="check"></span>
                    </label>
                </div>
            </div>

            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label" for="fld-description">Descripción</label>
                    <textarea class="textarea" id="fld-description" name="description" rows="4">Dominio principal de Sulime.</textarea>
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
                    <textarea class="textarea trumbowyg" id="fld-notes_md" name="notes_md" rows="4">Renovar 30 días antes del vencimiento.</textarea>
                </div>
            </div>

        </div>
    </div>


    <div class="field is-grouped is-justify-content-flex-end">
        <button class="button is-primary" type="button" onclick="return false;"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</button>
        <a class="button is-light" href="<?= base_url('admin/service') ?>">Cancelar</a>
    </div>
</form>
