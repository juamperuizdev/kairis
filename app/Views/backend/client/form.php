<script>
    $(function() {
        $('select[name="state"]').selectize({
            create: false,
            maxItems: 1,
            allowEmptyOption: true,
            sortField: 'text',
            placeholder: 'Seleccionar ...'
        });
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
                    window.location.href = '<?= base_url('clients/') ?>';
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
            url: '<?= base_url('clients/save') ?>',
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

    <input type="hidden" name="action" value="<?= isset($client->id) ? 'update' : 'add' ?>" />
    <input type="hidden" name="id" value="<?= isset($client->id) ? $client->id : '' ?>" />

    <div class="hz-form-box">

        <h2>Datos</h2>

        <div class="columns">

            <div class="column is-narrow">
                <div class="field">
                    <label class="hz-field-label">Estado</label>
                    <div class="select is-fullwidth">
                        <select name="status">
                            <option value="">Seleccionar ...</option>
                            <?php foreach (App\Helpers\Filter::$status as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($client->status) && (string) $k === (string) $client->status) {
                                                                echo 'selected="selected"';
                                                            } elseif (!isset($client->status) && $k == 1) {
                                                                echo 'selected="selected"';
                                                            } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Nombre <span class="has-text-danger">*</span></label>
                    <input class="input required" type="text" name="name" value="<?= esc($client->name ?? '') ?>" maxlength="100">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Razón social</label>
                    <input class="input" type="text" name="legal_name" value="<?= esc($client->legal_name ?? '') ?>" maxlength="300">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">NIF/CIF</label>
                    <input class="input" type="text" name="vat_number" value="<?= esc($client->vat_number ?? '') ?>" maxlength="9">
                </div>
            </div>

        </div>

        <div class="columns">

            <div class="column is-narrow">
                <div class="field">
                    <label class="hz-field-label">Administrador</label>
                    <div class="select is-fullwidth">
                        <select name="id_administrator">
                            <option value="">Seleccionar ...</option>
                            <?php foreach (($administrators ?? []) as $administrator) { ?>
                                <option value="<?= $administrator->id ?>" <?php if (isset($client->id_administrator) && (int) $client->id_administrator === (int) $administrator->id) {
                                                                                echo 'selected="selected"';
                                                                            } ?>><?= esc($administrator->name . ' ' . $administrator->surname) ?></option>
                            <?php } ?>
                        </select>
                        <span class="help">Asociado al cliente</span>
                    </div>
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Teléfono</label>
                    <input class="input" type="text" name="phone" value="<?= esc($client->phone ?? '') ?>" maxlength="9">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Email</label>
                    <input class="input" type="email" name="email" value="<?= esc($client->email ?? '') ?>" maxlength="100">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Web</label>
                    <input class="input" type="url" name="website" value="<?= esc($client->website ?? '') ?>" maxlength="100">
                </div>
            </div>

        </div>

        <div class="columns">

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Dirección</label>
                    <input class="input" type="text" name="address" value="<?= esc($client->address ?? '') ?>" maxlength="300">
                </div>
            </div>

        </div>

        <div class="columns">

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Código postal</label>
                    <input class="input" type="text" name="zip" value="<?= esc($client->zip ?? '') ?>" maxlength="5">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Localidad</label>
                    <input class="input" type="text" name="location" value="<?= esc($client->location ?? '') ?>" maxlength="100">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Provincia</label>
                    <div class="control">
                        <select name="state" id="state" placeholder="Seleccionar ...">
                            <option value="">Seleccionar ...</option>
                            <?php foreach (App\Helpers\Country::$states as $k => $v) { ?>
                                <option value="<?= esc($k) ?>" <?php if (isset($client->state) && $k == $client->state) {
                                                                    echo 'selected="selected"';
                                                                } ?>><?= esc($v) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="columns is-multiline">
            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label">Notas internas</label>
                    <textarea class="textarea trumbowyg" name="notes_md" rows="4"><?= esc($client->notes_md ?? '') ?></textarea>
                </div>
            </div>
        </div>

    </div>

    <div class="hz-form-box">

        <h2>Imagen</h2>

        <div class="field">
            <label class="hz-field-label">Logotipo</label>
            <div class="file has-name is-fullwidth">
                <label class="file-label">
                    <input class="file-input" type="file" name="image" accept="image/*" onchange="attachmentName('image')">
                    <span class="file-cta">
                        <span class="file-icon"><i class="fas fa-upload"></i></span>
                        <span class="file-label">Seleccionar imagen...</span>
                    </span>
                    <span class="file-name" id="attachment-image"><?= !empty($client->image) ? esc($client->image) : 'Sin archivo'; ?></span>
                </label>
            </div>
        </div>

        <?php if (!empty($client->image)) { ?>
            <div class="field">
                <label class="hz-field-label">Imagen actual</label>
                <a href="<?= base_url('documents/client/' . $client->image) ?>" data-fancybox title="Ampliar imagen"><img style="max-width:200px;" src="<?= base_url('documents/client/' . $client->image) ?>" alt="<?= esc($client->name ?? '') ?>"></a>
            </div>
            <a class="button is-small is-danger" onclick="javascript:eliminarImagen(<?= $client->id ?>, '<?= esc($client->image) ?>');" title="Eliminar imagen"><span class="icon"><i class="fa-solid fa-trash"></i></span> <span>Eliminar imagen</span></a>
        <?php } ?>

    </div>

    <div class="buttons">
        <a class="button is-primary" onclick="javascript:guardar();"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</a>
        <a class="button is-light" href="<?= base_url('clients/') ?>">Cancelar</a>
    </div>

</form>