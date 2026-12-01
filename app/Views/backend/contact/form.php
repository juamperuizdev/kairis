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
                    window.location.href = '<?= base_url('contacts/') ?>';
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
            url: '<?= base_url('contacts/save') ?>',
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

    <input type="hidden" name="action" value="<?= isset($contact->id) ? 'update' : 'add' ?>" />
    <input type="hidden" name="id" value="<?= isset($contact->id) ? $contact->id : '' ?>" />

    <div class="hz-form-box">

        <h2>Datos</h2>

        <div class="columns">

            <?php if (!empty($clients)): ?>
                <div class="column is-narrow">
                    <div class="field">
                        <label class="hz-field-label">Cliente</label>
                        <div class="select is-fullwidth">
                            <select name="id_client">
                                <option value="">Seleccionar ...</option>
                                <?php foreach ($clients as $client) { ?>
                                    <option value="<?= $client->id ?>" <?php if (isset($contact->id_client) && (int) $contact->id_client === (int) $client->id) { echo 'selected="selected"'; } ?>><?= $client->name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Nombre <span class="has-text-danger">*</span></label>
                    <input class="input required" type="text" name="name" value="<?= esc($contact->name ?? '') ?>" maxlength="100">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Apellidos</label>
                    <input class="input" type="text" name="surname" value="<?= esc($contact->surname ?? '') ?>" maxlength="100">
                </div>
            </div>

        </div>

        <div class="columns">

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Teléfono</label>
                    <input class="input" type="tel" name="phone" value="<?= esc($contact->phone ?? '') ?>" maxlength="9">
                </div>
            </div>

            <div class="column">
                <div class="field">
                    <label class="hz-field-label">Email</label>
                    <input class="input" type="email" name="email" value="<?= esc($contact->email ?? '') ?>" maxlength="100">
                </div>
            </div>

        </div>

        <div class="field">
            <label class="hz-field-label">Notas internas</label>
            <textarea class="textarea trumbowyg" name="notes_md" rows="4"><?= esc($contact->notes_md ?? '') ?></textarea>
        </div>

    </div>

    <div class="buttons">
        <a class="button is-primary" onclick="javascript:guardar();"><span class="icon"><i class="fa-solid fa-floppy-disk"></i></span> <span>Guardar</span></a>
        <a class="button is-light" href="<?= base_url('contacts/') ?>">Cancelar</a>
    </div>

</form>