<script>
    function guardar() {

        let form = $('#form').get(0);
        let formData = new FormData(form);

        // Comprobación de campos obligatorios
        let campos_vacios = $('#form .required').filter(function() {
            return $(this).val() === "";
        }).length;
        if (campos_vacios > 0) {
            showToastify('error', 'Faltan campos obligatorios');
            return false;
        }
        if ($('select[name="status"]').val() == '') {
            showToastify('error', 'Debe seleccionar el estado');
            return false;
        }
        if ($('select[name="role"]').val() == '') {
            showToastify('error', 'Debe seleccionar el rol');
            return false;
        }

        $('#modal-loader').addClass('is-active');

        let callback = function(data, textStatus) {

            $('#modal-loader').removeClass('is-active');

            if (data.status) {
                showToastify('success', data.message);
                setTimeout(function() {
                    window.location.href = '<?= base_url('administrators/') ?>';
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
            url: '<?= base_url('administrators/save') ?>',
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

    <input type="hidden" name="action" value="<?= isset($administrator->id) ? 'update' : 'add' ?>" />
    <input type="hidden" name="id" value="<?= isset($administrator->id) ? $administrator->id : '' ?>" />

    <div class="hz-form-box">

        <h2>Datos</h2>

        <div class="columns">

            <div class="column is-narrow">
                <div class="field">
                    <label class="hz-field-label">Estado <span class="has-text-danger">*</span></label>
                    <div class="select is-fullwidth">
                        <select name="status">
                            <option value="">Seleccionar ...</option>
                                <?php foreach (App\Helpers\Filter::$status as $k => $v) { ?>
                                    <option value="<?= $k ?>" <?php if (isset($administrator->status) && $k == $administrator->status) { echo 'selected="selected"'; } ?>><?= $v ?></option>
                                <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-narrow">
                <div class="field">
                    <label class="hz-field-label">Rol <span class="has-text-danger">*</span></label>
                    <div class="select is-fullwidth">
                        <select name="role">
                            <option value="ADMIN">Administrador</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Nombre <span class="has-text-danger">*</span></label>
                    <input class="input required" type="text" name="name" value="<?= $administrator->name ?? '' ?>" maxlength="100">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Apellidos <span class="has-text-danger">*</span></label>
                    <input class="input required" type="text" name="surname" value="<?= $administrator->surname ?? '' ?>" maxlength="100">
                </div>
            </div>

        </div>

        <div class="columns">

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Email <span class="has-text-danger">*</span></label>
                    <input class="input required" type="email" name="email" value="<?= $administrator->email ?? '' ?>" maxlength="100">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Teléfono</label>
                    <input class="input" type="text" name="phone" value="<?= $administrator->phone ?? '' ?>" maxlength="9">
                    <p class="help">9 dígitos, sin espacios.</p>
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Contraseña </label>
                    <input class="input" type="password" name="password" value="">
                    <p class="help">Dejar vacío para mantener la contraseña actual</p>
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Contraseña (Repetir)</label>
                    <input class="input" type="password" name="password2" value="">
                    <p class="help">Dejar vacío para mantener la contraseña actual</p>
                </div>
            </div>
        </div>

    </div>

    <div class="buttons">
        <a class="button is-primary" type="button" onclick="guardar()"><span class="icon"><i class="fa-solid fa-floppy-disk"></i></span> <span>Guardar</span></a>
        <a class="button is-light" href="<?= base_url('administrators/') ?>">Cancelar</a>
    </div>

</form>