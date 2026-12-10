<script>

    $(function() {

        <?php if (($focus ?? '') === 'renewals'): ?>
            // Desplazamiento a la sección de renovaciones cuando se accede por su URL
            let seccionRenovaciones = document.getElementById('renewals');
            if (seccionRenovaciones) {
                seccionRenovaciones.scrollIntoView({ behavior: 'smooth' });
            }
        <?php endif ?>

    });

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
                    window.location.href = '<?= $return_url ?? base_url('services/') ?>';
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
            url: '<?= base_url('services/save') ?>',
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

    // Elimina una renovación desde la ficha del servicio
    function eliminarRenovacion(id) {

        if (!confirm('¿Estás seguro que deseas borrar la renovación seleccionada?')) {
            return false;
        }

        $.ajax({
            type: "POST",
            url: '<?= base_url('services/' . $service->id . '/renewals/delete') ?>',
            dataType: "JSON",
            data: { id: id },
            success: function(data) {
                if (data.status) {
                    showToastify('success', data.message);
                    setTimeout(function() {
                        window.location.reload();
                    }, 500);
                } else {
                    showToastify('error', data.message);
                }
            },
            error: function() {
                showToastify('error', 'Error');
            }
        });
    }
</script>

<form id="form">

    <input type="hidden" name="action" value="<?= isset($service->id) ? 'update' : 'add' ?>" />
    <input type="hidden" name="id" value="<?= isset($service->id) ? $service->id : '' ?>" />

    <div class="hz-form-box">

        <h2>Datos</h2>

        <div class="columns is-multiline">

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Nombre <span class="has-text-danger">*</span></label>
                    <input class="input required" type="text" name="name" value="<?= esc($service->name ?? '') ?>" maxlength="100">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Cliente</label>
                    <div class="select is-fullwidth">
                        <select name="id_client">
                            <option value="">Seleccionar ...</option>
                            <?php foreach (($clients ?? []) as $client) { ?>
                                <option value="<?= $client->id ?>" <?php if (isset($service->id_client) && (int) $service->id_client === (int) $client->id) {
                                                                        echo 'selected="selected"';
                                                                    } ?>><?= esc($client->name) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Proyecto</label>
                    <div class="select is-fullwidth">
                        <select name="id_project">
                            <option value="">Seleccionar ...</option>
                            <?php foreach (($projects ?? []) as $project) { ?>
                                <option value="<?= $project->id ?>" <?php if (isset($service->id_project) && (int) $service->id_project === (int) $project->id) {
                                                                        echo 'selected="selected"';
                                                                    } ?>><?= esc($project->title) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Proveedor</label>
                    <div class="select is-fullwidth">
                        <select name="id_provider">
                            <option value="">Seleccionar ...</option>
                            <?php foreach (($providers ?? []) as $provider) { ?>
                                <option value="<?= $provider->id ?>" <?php if (isset($service->id_provider) && (int) $service->id_provider === (int) $provider->id) {
                                                                        echo 'selected="selected"';
                                                                    } ?>><?= esc($provider->name) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Tipo</label>
                    <div class="select is-fullwidth">
                        <select name="type">
                            <?php foreach (\App\Models\ServiceModel::$type as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($service->type) && (string) $k === (string) $service->type) {
                                                                echo 'selected="selected"';
                                                            } elseif (!isset($service->type) && $k === 'DOMAIN') {
                                                                echo 'selected="selected"';
                                                            } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Estado</label>
                    <div class="select is-fullwidth">
                        <select name="status">
                            <?php foreach (\App\Models\ServiceModel::$status as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($service->status) && (string) $k === (string) $service->status) {
                                                                echo 'selected="selected"';
                                                            } elseif (!isset($service->status) && $k === 'ACTIVE') {
                                                                echo 'selected="selected"';
                                                            } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Ciclo de facturación</label>
                    <div class="select is-fullwidth">
                        <select name="billing_cycle">
                            <?php foreach (\App\Models\ServiceModel::$billing_cycle as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($service->billing_cycle) && (string) $k === (string) $service->billing_cycle) {
                                                                echo 'selected="selected"';
                                                            } elseif (!isset($service->billing_cycle) && $k === 'ANNUAL') {
                                                                echo 'selected="selected"';
                                                            } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Autorenovación</label>
                    <div class="cl-toggle-switch">
                        <label class="cl-switch">
                            <input type="checkbox" name="auto_renew_enabled" value="1" <?= (isset($service->auto_renew_enabled) && $service->auto_renew_enabled == 1) ? 'checked' : '' ?>>
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>

        </div>

        <div class="columns is-multiline">
            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label">Descripción</label>
                    <textarea class="textarea" name="description" rows="4"><?= esc($service->description ?? '') ?></textarea>
                </div>
            </div>
        </div>

    </div>

    <div class="hz-form-box">

        <h2>Notas</h2>

        <div class="columns is-multiline">
            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label">Notas internas</label>
                    <textarea class="textarea trumbowyg" name="notes_md" rows="4"><?= esc($service->notes_md ?? '') ?></textarea>
                </div>
            </div>
        </div>

    </div>

    <?php if (isset($service->id)) { ?>
        <div class="hz-form-box" id="renewals">

            <h2>Renovaciones</h2>

            <div class="block">
                <a class="button is-small is-primary" href="<?= base_url('services/' . $service->id . '/renewals/new') ?>"><span class="icon"><i class="fa-solid fa-plus"></i></span><span>Nueva renovación</span></a>
            </div>

            <?php
            $totalRenovaciones = 0;
            foreach (($renewals ?? []) as $renewal) {
                $totalRenovaciones += (float) ($renewal->renewal_amount ?? 0);
            }
            ?>

            <div class="table-container">
                <table class="table is-fullwidth is-striped is-hoverable is-vcentered is-narrow hz-table">
                    <thead>
                        <tr>
                            <th class="has-text-centered">Fecha</th>
                            <th class="has-text-centered">Importe</th>
                            <th class="has-text-centered">Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($renewals)) { ?>
                            <tr>
                                <td colspan="4" class="has-text-centered">Sin renovaciones registradas</td>
                            </tr>
                        <?php } ?>
                        <?php foreach (($renewals ?? []) as $renewal) { ?>
                            <tr id="renewal-<?= $renewal->id ?>">
                                <td class="has-text-centered"><?= !empty($renewal->renewal_date) ? date('d/m/Y', strtotime($renewal->renewal_date)) : '-' ?></td>
                                <td class="has-text-centered"><?= number_format((float) ($renewal->renewal_amount ?? 0), 2, ',', '.') ?> €</td>
                                <td class="has-text-centered"><?= \App\Models\RenewalModel::$status_tag[$renewal->status] ?? esc($renewal->status ?? '-') ?></td>
                                <td class="has-text-right">
                                    <div class="buttons is-right">
                                        <a class="hz-action" href="<?= base_url('services/' . $service->id . '/renewals/' . $renewal->id . '/form/') ?>" title="Editar renovación"><span class="icon"><i class="fa-solid fa-pen"></i></span></a>
                                        <a class="hz-action is-danger" onclick="javascript:eliminarRenovacion(<?= $renewal->id ?>);" title="Eliminar renovación"><span class="icon"><i class="fa-solid fa-trash-can"></i></span></a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="has-text-right has-text-weight-bold">Total</td>
                            <td class="has-text-centered has-text-weight-bold"><?= number_format($totalRenovaciones, 2, ',', '.') ?> €</td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    <?php } ?>

    <div class="buttons">
        <a class="button is-primary" onclick="javascript:guardar();"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</a>
        <a class="button is-light" href="<?= $return_url ?? base_url('services/') ?>">Cancelar</a>
    </div>

</form>
