<script>

    function guardar() {

        let form = $('#form').get(0);
        let formData = new FormData(form);

        let campos_vacios = $('#form .required').filter(function() {
            return $(this).val() === "";
        }).length;
        if (campos_vacios > 0) {
            showToastify('error', 'Faltan campos obligatorios');
            return false;
        }

        $('#modal-loader').addClass('is-active');

        let callback = function(data, textStatus) {

            $('#modal-loader').removeClass('is-active');

            if (data.status) {
                showToastify('success', data.message);
                setTimeout(function() {
                    window.location.href = '<?= base_url('tasks/') ?>';
                }, 500);
            } else {
                showToastify('error', data.message);
            }
        };

        $.ajax({
            type: "POST",
            enctype: "multipart/form-data",
            processData: false,
            contentType: false,
            cache: false,
            url: '<?= base_url('tasks/save') ?>',
            dataType: "JSON",
            data: formData,
            success: callback,
            error: function(x, t, e) {
                $('#modal-loader').removeClass('is-active');
                showToastify('error', x.responseJSON.message);
            }
        });

        return false;
    }

</script>

<form id="form">

    <input type="hidden" name="action" value="<?= isset($task->id) ? 'update' : 'add' ?>" />
    <input type="hidden" name="id" value="<?= isset($task->id) ? $task->id : '' ?>" />
    <input type="hidden" name="id_administrator" value="<?= esc($administrator->id ?? '') ?>" />

    <div class="hz-form-box">

        <h2>Datos</h2>

        <div class="columns">

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Proyecto</label>
                    <div class="select is-fullwidth">
                        <select name="id_project">
                            <option value="">Seleccionar ...</option>
                            <?php foreach (($projects ?? []) as $project) { ?>
                                <option value="<?= $project->id ?>" <?php if (isset($task->id_project) && (int) $task->id_project === (int) $project->id) { echo 'selected="selected"'; } ?>><?= esc($project->title) ?><?= !empty($project->client_name) ? ' [' . esc($project->client_name) . ']' : '' ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Tipo</label>
                    <div class="select is-fullwidth">
                        <select name="type">
                            <?php foreach (\App\Models\TaskModel::$type as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($task->type) && (string) $k === (string) $task->type) { echo 'selected="selected"'; } elseif (!isset($task->type) && $k === 'TASK') { echo 'selected="selected"'; } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Estado</label>
                    <div class="select is-fullwidth">
                        <select name="status">
                            <?php foreach (\App\Models\TaskModel::$status as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($task->status) && (string) $k === (string) $task->status) { echo 'selected="selected"'; } elseif (!isset($task->status) && $k === 'PENDING') { echo 'selected="selected"'; } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Prioridad</label>
                    <div class="select is-fullwidth">
                        <select name="priority">
                            <?php foreach (\App\Models\TaskModel::$priority as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($task->priority) && (string) $k === (string) $task->priority) { echo 'selected="selected"'; } elseif (!isset($task->priority) && $k === 'MEDIUM') { echo 'selected="selected"'; } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="columns">

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Título <span class="has-text-danger">*</span></label>
                    <input class="input required" type="text" name="title" value="<?= esc($task->title ?? '') ?>" maxlength="100">
                </div>
            </div>

        </div>

        <div class="columns">

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Etiqueta</label>
                    <input class="input" type="text" name="tag" value="<?= esc($task->tag ?? '') ?>" maxlength="50">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Issue de GitHub</label>
                    <input class="input" type="number" name="github_issue_id" value="<?= esc($task->github_issue_id ?? '') ?>" min="0" step="1">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Minutos</label>
                    <input class="input" type="number" name="minutes" value="<?= esc($task->minutes ?? 0) ?>" min="0" step="1">
                </div>
            </div>

        </div>

        <div class="field">
            <label class="hz-field-label">Descripción</label>
            <textarea class="textarea" name="description" rows="4"><?= esc($task->description ?? '') ?></textarea>
        </div>

    </div>

    <div class="hz-form-box">

        <h2>Notas</h2>

        <div class="field">
            <label class="hz-field-label">Notas internas</label>
            <textarea class="textarea trumbowyg" name="notes_md" rows="4"><?= esc($task->notes_md ?? '') ?></textarea>
        </div>

    </div>

    <div class="buttons">
        <a class="button is-primary" onclick="javascript:guardar();"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</a>
        <a class="button is-light" href="<?= base_url('tasks/') ?>">Cancelar</a>
    </div>

</form>
