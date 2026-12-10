<?php
$fechaRenovacion = !empty($renewal->renewal_date) ? $renewal->renewal_date : '';
?>
<script>

    let renewalDatepicker = null;

    $(function() {

        // Selector de fecha en formato español; el valor real se envía en ISO
        renewalDatepicker = new AirDatepicker('#renewal_date_display', {
            locale: {
                days: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                daysShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                daysMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
                months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                monthsShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                today: 'Hoy',
                clear: 'Limpiar',
                dateFormat: 'dd/MM/yyyy',
                timeFormat: 'HH:mm',
                firstDay: 1
            },
            dateFormat: 'dd/MM/yyyy',
            altField: '#renewal_date',
            altFieldDateFormat: 'yyyy-MM-dd',
            selectedDates: <?= $fechaRenovacion !== '' ? "['" . esc($fechaRenovacion . 'T00:00:00', 'js') . "']" : '[]' ?>,
            buttons: ['today', 'clear'],
            autoClose: true,
            firstDay: 1
        });

        // Sugiere la fecha de la próxima renovación según el ciclo del servicio
        function fechaSugerida(ciclo) {

            let fecha = new Date();

            if (ciclo === 'MONTHLY') {
                fecha.setMonth(fecha.getMonth() + 1);
            } else if (ciclo === 'BIMONTHLY') {
                fecha.setMonth(fecha.getMonth() + 2);
            } else if (ciclo === 'ANNUAL') {
                fecha.setFullYear(fecha.getFullYear() + 1);
            } else {
                return '';
            }

            let mes = String(fecha.getMonth() + 1).padStart(2, '0');
            let dia = String(fecha.getDate()).padStart(2, '0');

            return fecha.getFullYear() + '-' + mes + '-' + dia;
        }

        // Al seleccionar un servicio en un alta, sugiere la fecha según su ciclo
        $('select[name="id_service"]').on('change', function() {

            if ($('input[name="action"]').val() !== 'add') {
                return;
            }

            let opcion = $(this).find('option:selected');
            if (!opcion.val()) {
                return;
            }

            let fecha = $('input[name="renewal_date"]');
            if (fecha.val() === '') {
                let sugerida = fechaSugerida(opcion.data('cycle'));
                if (sugerida !== '') {
                    renewalDatepicker.selectDate(new Date(sugerida + 'T00:00:00'));
                }
            }
        });

        <?php if (($action ?? 'add') === 'add' && !empty($id_service)): ?>
            $('select[name="id_service"]').trigger('change');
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
            url: '<?= $save_url ?? base_url('services/') ?>',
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

<?php
$selectedService = isset($renewal->id_service) ? (int) $renewal->id_service : (int) ($id_service ?? 0);
?>

<form id="form">

    <input type="hidden" name="action" value="<?= isset($renewal->id) ? 'update' : 'add' ?>" />
    <input type="hidden" name="id" value="<?= isset($renewal->id) ? $renewal->id : '' ?>" />

    <div class="hz-form-box">

        <h2>Datos</h2>

        <div class="columns is-multiline">

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Servicio <span class="has-text-danger">*</span></label>
                    <div class="select is-fullwidth">
                        <select class="required" name="id_service">
                            <option value="">Seleccionar ...</option>
                            <?php foreach (($services ?? []) as $service) { ?>
                                <option value="<?= $service->id ?>"
                                    data-cycle="<?= esc($service->billing_cycle ?? '') ?>"
                                    <?= $selectedService === (int) $service->id ? 'selected="selected"' : '' ?>><?= esc($service->name . (!empty($service->client_name) ? ' · ' . $service->client_name : '')) ?></option>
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
                            <?php foreach (\App\Models\RenewalModel::$status as $k => $v) { ?>
                                <option value="<?= $k ?>" <?php if (isset($renewal->status) && (string) $k === (string) $renewal->status) {
                                                                echo 'selected="selected"';
                                                            } elseif (!isset($renewal->status) && $k === 'PENDING') {
                                                                echo 'selected="selected"';
                                                            } ?>><?= $v ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Fecha de renovación</label>
                    <input class="input" id="renewal_date_display" type="text" value="<?= $fechaRenovacion !== '' ? date('d/m/Y', strtotime($fechaRenovacion)) : '' ?>" placeholder="dd/mm/aaaa" autocomplete="off" readonly>
                    <input type="hidden" id="renewal_date" name="renewal_date" value="<?= esc($fechaRenovacion) ?>">
                </div>
            </div>

            <div class="column is-12 is-6-desktop">
                <div class="field">
                    <label class="hz-field-label">Importe</label>
                    <input class="input" type="number" name="renewal_amount" step="0.01" min="0" value="<?= esc($renewal->renewal_amount ?? '') ?>">
                </div>
            </div>

            <div class="column is-12">
                <div class="field">
                    <label class="hz-field-label">Notas</label>
                    <textarea class="textarea trumbowyg" name="renewal_notes" rows="4"><?= esc($renewal->renewal_notes ?? '') ?></textarea>
                </div>
            </div>

        </div>

    </div>

    <div class="buttons">
        <a class="button is-primary" onclick="javascript:guardar();"><i class="fa-solid fa-floppy-disk mr-2"></i>Guardar</a>
        <a class="button is-light" href="<?= $return_url ?? base_url('services/') ?>">Cancelar</a>
    </div>

</form>
