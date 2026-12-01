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
                    window.location.href = '<?= base_url('providers/') ?>';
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
            url: '<?= base_url('providers/save') ?>',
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

    <input type="hidden" name="action" value="<?= isset($provider->id) ? 'update' : 'add' ?>" />
    <input type="hidden" name="id" value="<?= isset($provider->id) ? $provider->id : '' ?>" />

    <div class="hz-form-box">

        <h2>Datos</h2>

        <div class="columns is-multiline">

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Nombre <span class="has-text-danger">*</span></label>
                    <input class="input required" type="text" name="name" value="<?= esc($provider->name ?? '') ?>" maxlength="100">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Web</label>
                    <input class="input" type="url" name="website" value="<?= esc($provider->website ?? '') ?>" maxlength="100">
                </div>
            </div>

            <div class="column is-narrow">
                <div class="field">
                    <label class="hz-field-label">Doble factor activado</label>
                    <div class="select is-fullwidth">
                        <select name="two_factor_enabled">
                            <?php foreach (App\Helpers\Filter::$status as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($provider->two_factor_enabled) && (string) $k === (string) $provider->two_factor_enabled) { echo 'selected="selected"'; } elseif (!isset($provider->two_factor_enabled) && $k == 0) { echo 'selected="selected"'; } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="columns is-multiline">
            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label">Descripción</label>
                    <textarea class="textarea" name="description" rows="4"><?= esc($provider->description ?? '') ?></textarea>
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
                    <span class="file-name" id="attachment-image"><?= !empty($provider->image) ? esc($provider->image) : 'Sin archivo'; ?></span>
                </label>
            </div>
        </div>

        <?php if (!empty($provider->image)) { ?>
            <div class="field">
                <label class="hz-field-label">Imagen actual</label>
                <a href="<?= base_url('documents/provider/' . $provider->image) ?>" data-fancybox title="Ampliar imagen"><img style="max-width:200px;" src="<?= base_url('documents/provider/' . $provider->image) ?>" alt="<?= esc($provider->name ?? '') ?>"></a>
            </div>
            <a class="button is-small is-danger" onclick="javascript:eliminarImagen(<?= $provider->id ?>, '<?= esc($provider->image) ?>');" title="Eliminar imagen"><span class="icon"><i class="fa-solid fa-trash"></i></span> <span>Eliminar imagen</span></a>
        <?php } ?>

    </div>

    <div class="buttons">
        <a class="button is-primary" onclick="javascript:guardar();"><span class="icon"><i class="fa-solid fa-floppy-disk"></i></span> <span>Guardar</span></a>
        <a class="button is-light" href="<?= base_url('providers/') ?>">Cancelar</a>
    </div>

</form>
