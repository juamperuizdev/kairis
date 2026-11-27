<?php
/**
 * Formulario de Renovación. Valores de ejemplo para la maquetación.
 */
$title = 'Editar renovación';
$page  = 'renewal';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title"><?= esc($title) ?></h1>
        <p class="hz-page-subtitle">Renovaciones · Kairis</p>
    </div>
    <a class="button is-light" href="<?= base_url('admin/renewal') ?>">
        <i class="fa-solid fa-arrow-left mr-2"></i>Volver al listado
    </a>
</section>

<form id="form-renewal" method="post" action="#">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="1">

    <div class="hz-form-box">
        <h2>Datos</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-id_service">Servicio</label>
                    <div class="select is-fullwidth">
                        <select id="fld-id_service" name="id_service">
                        <option value="1" selected>Dominio sulime.net</option>
                        <option value="2">VPS staging</option>
                        <option value="3">Mantenimiento Arfillo</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-renewal_date">Fecha de renovación</label>
                    <input class="input" id="fld-renewal_date" type="date" name="renewal_date" value="2026-12-02">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-renewal_amount">Importe</label>
                    <input class="input" id="fld-renewal_amount" type="number" name="renewal_amount" value="145.00">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-status">Estado</label>
                    <div class="select is-fullwidth">
                        <select id="fld-status" name="status">
                        <option value="PENDING" selected>Pending</option>
                        <option value="COMPLETED">Completed</option>
                        <option value="CANCELLED">Cancelled</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label" for="fld-renewal_notes">Notas</label>
                    <textarea class="textarea" id="fld-renewal_notes" name="renewal_notes" rows="4">Renovación anual del dominio.</textarea>
                </div>
            </div>

        </div>
    </div>


    <div class="field is-grouped is-justify-content-flex-end">
        <button class="button is-primary" type="button" onclick="return false;"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</button>
        <a class="button is-light" href="<?= base_url('admin/renewal') ?>">Cancelar</a>
    </div>
</form>
