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
                    window.location.href = '<?= base_url('projects/') ?>';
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
            url: '<?= base_url('projects/save') ?>',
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

    <input type="hidden" name="action" value="<?= isset($project->id) ? 'update' : 'add' ?>" />
    <input type="hidden" name="id" value="<?= isset($project->id) ? $project->id : '' ?>" />

    <div class="hz-form-box">

        <h2>Datos</h2>

        <div class="columns">

            <div class="column is-narrow">
                <div class="field">
                    <label class="hz-field-label">Estado</label>
                    <div class="select is-fullwidth">
                        <select name="status">
                            <?php foreach (\App\Models\ProjectModel::$status as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($project->status) && (string) $k === (string) $project->status) { echo 'selected="selected"'; } elseif (!isset($project->status) && $k === 'PENDING') { echo 'selected="selected"'; } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-3">
                <div class="field">
                    <label class="hz-field-label">Cliente</label>
                    <div class="select is-fullwidth">
                        <select name="id_client">
                            <option value="">Seleccionar ...</option>
                            <?php foreach (($clients ?? []) as $client) { ?>
                                <option value="<?= $client->id ?>" <?php if (isset($project->id_client) && (int) $project->id_client === (int) $client->id) { echo 'selected="selected"'; } ?>><?= esc($client->name) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Título <span class="has-text-danger">*</span></label>
                    <input class="input required" type="text" name="title" value="<?= esc($project->title ?? '') ?>" maxlength="100">
                </div>
            </div>

        </div>

        <div class="columns">
            
            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Presupuesto (€)</label>
                    <input class="input" type="number" name="budget" value="<?= esc($project->budget ?? 0) ?>" min="0" step="0.01">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Fecha de inicio</label>
                    <input class="input" type="date" name="start_date" value="<?= esc($project->start_date ?? '') ?>">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Fecha de fin</label>
                    <input class="input" type="date" name="end_date" value="<?= esc($project->end_date ?? '') ?>">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Progreso (completado)</label>
                    <input class="input" type="number" name="percentage" value="<?= esc($project->percentage ?? 0) ?>" min="0" max="100" step="1">
                    <span class="help">Rango: 1 a 100%</span>
                </div>
            </div>            

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Tarifa por hora (€)</label>
                    <input class="input" type="number" name="hourly_rate" value="<?= esc($project->hourly_rate ?? 0) ?>" min="0" step="0.01">
                </div>
            </div>

        </div>

        <div class="field">
            <label class="hz-field-label">Descripción</label>
            <textarea class="textarea" name="description" rows="4"><?= esc($project->description ?? '') ?></textarea>
        </div>

    </div>

    <div class="buttons">
        <a class="button is-primary" onclick="javascript:guardar();"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</a>
        <a class="button is-light" href="<?= base_url('projects/') ?>">Cancelar</a>
    </div>

</form>
