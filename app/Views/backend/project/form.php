<?php
/**
 * Formulario de Proyecto. Valores de ejemplo para la maquetación.
 */
$title = 'Editar proyecto';
$page  = 'project';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title"><?= esc($title) ?></h1>
        <p class="hz-page-subtitle">Proyectos · Kairis</p>
    </div>
    <a class="button is-light" href="<?= base_url('admin/project') ?>">
        <i class="fa-solid fa-arrow-left mr-2"></i>Volver al listado
    </a>
</section>

<form id="form-project" method="post" action="#">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="1">

    <div class="hz-form-box">
        <h2>Datos</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-title">Título</label>
                    <input class="input" id="fld-title" type="text" name="title" value="Rediseño portal DermaQSD">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-id_client">Cliente</label>
                    <div class="select is-fullwidth">
                        <select id="fld-id_client" name="id_client">
                        <option value="1">Sulime Diseño de Soluciones</option>
                        <option value="2" selected>DermaQSalud Digital</option>
                        <option value="3">Arfillo</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-status">Estado</label>
                    <div class="select is-fullwidth">
                        <select id="fld-status" name="status">
                        <option value="PENDING">Pending</option>
                        <option value="PROCESS" selected>Process</option>
                        <option value="FINISHED">Finished</option>
                        <option value="PAID">Paid</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-start_date">Fecha de inicio</label>
                    <input class="input" id="fld-start_date" type="date" name="start_date" value="2026-10-01">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-end_date">Fecha de fin</label>
                    <input class="input" id="fld-end_date" type="date" name="end_date" value="2026-12-31">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-percentage">Progreso (%)</label>
                    <input class="input" id="fld-percentage" type="number" name="percentage" value="0.72">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-budget">Presupuesto</label>
                    <input class="input" id="fld-budget" type="number" name="budget" value="12500.00">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-hourly_rate">Tarifa por hora</label>
                    <input class="input" id="fld-hourly_rate" type="number" name="hourly_rate" value="75.00">
                </div>
            </div>

            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label" for="fld-description">Descripción</label>
                    <textarea class="textarea" id="fld-description" name="description" rows="4">Rediseño completo del portal y migración de contenidos.</textarea>
                </div>
            </div>

        </div>
    </div>


    <div class="field is-grouped is-justify-content-flex-end">
        <button class="button is-primary" type="button" onclick="return false;"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</button>
        <a class="button is-light" href="<?= base_url('admin/project') ?>">Cancelar</a>
    </div>
</form>
