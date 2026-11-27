<?php
/**
 * Formulario de Tarea. Valores de ejemplo para la maquetación.
 */
$title = 'Editar tarea';
$page  = 'task';
?>
<section class="hz-page-toolbar">
    <div>
        <h1 class="hz-page-title"><?= esc($title) ?></h1>
        <p class="hz-page-subtitle">Tareas · Kairis</p>
    </div>
    <a class="button is-light" href="<?= base_url('admin/task') ?>">
        <i class="fa-solid fa-arrow-left mr-2"></i>Volver al listado
    </a>
</section>

<form id="form-task" method="post" action="#">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="1">

    <div class="hz-form-box">
        <h2>Datos</h2>
        <div class="columns is-multiline">
            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-title">Título</label>
                    <input class="input" id="fld-title" type="text" name="title" value="Revisar propuesta">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-id_project">Proyecto</label>
                    <div class="select is-fullwidth">
                        <select id="fld-id_project" name="id_project">
                        <option value="1" selected>Rediseño portal DermaQSD</option>
                        <option value="2">Backend Kairis CRM</option>
                        <option value="3">Migración servidores</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-id_administrator">Responsable</label>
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
                    <label class="hz-field-label" for="fld-type">Tipo</label>
                    <div class="select is-fullwidth">
                        <select id="fld-type" name="type">
                        <option value="TASK" selected>Task</option>
                        <option value="INCIDENT">Incident</option>
                        <option value="MAINTENANCE">Maintenance</option>
                        <option value="IMPROVEMENT">Improvement</option>
                        <option value="OTHER">Other</option>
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
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-priority">Prioridad</label>
                    <div class="select is-fullwidth">
                        <select id="fld-priority" name="priority">
                        <option value="LOW">Low</option>
                        <option value="MEDIUM">Medium</option>
                        <option value="HIGH" selected>High</option>
                        <option value="CRITICAL">Critical</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-tag">Etiqueta</label>
                    <input class="input" id="fld-tag" type="text" name="tag" value="diseño">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-github_issue_id">Issue de GitHub</label>
                    <input class="input" id="fld-github_issue_id" type="number" name="github_issue_id" value="128">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label" for="fld-minutes">Minutos</label>
                    <input class="input" id="fld-minutes" type="number" name="minutes" value="120">
                </div>
            </div>

            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label" for="fld-description">Descripción</label>
                    <textarea class="textarea" id="fld-description" name="description" rows="4">Revisar la propuesta enviada por el cliente.</textarea>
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
                    <textarea class="textarea trumbowyg" id="fld-notes_md" name="notes_md" rows="4">Pendiente de validación por el cliente.</textarea>
                </div>
            </div>

        </div>
    </div>


    <div class="field is-grouped is-justify-content-flex-end">
        <button class="button is-primary" type="button" onclick="return false;"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</button>
        <a class="button is-light" href="<?= base_url('admin/task') ?>">Cancelar</a>
    </div>
</form>
