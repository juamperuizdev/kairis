<script>
    $(function() {

        // Búsqueda inicial
        buscar();

        // Enviar el formulario de búsqueda al presionar la tecla Enter
        $(document).on('keypress', function(e) { if (e.which == 13) { e.preventDefault(); buscar(); } });

        // Enviar el formulario de búsqueda si cambia algún desplegable de la vista
        $(document).on('change', 'select', function() { buscar(); });

        // Clic en paginación
        $(document).on('click', '.pagination-link', function(e) {
            e.preventDefault();
            buscar($(this).attr('data-ci-pagination-page'));
            $('html, body').animate({ scrollTop: 0 }, 300); // Scroll hacia arriba
        });

    });

    function buscar(pagina) {

        let formData = $('#form-busqueda').serialize();
        let formUrl = (pagina) ? '<?= base_url(uri_string()) ?>search/' + pagina : '<?= base_url(uri_string()) ?>search';

        let callback = function(data, textStatus) {

            if (!data.status) {
                showToastify('error', data.message);
                $('.resultados-mostrados').html('0');
                $('.resultados-totales').html('0');
                $('#total').html('0');
                $('.div-paginacion').html('');
                $('.table tbody').html('<tr><td colspan="99" class="has-text-centered has-text-weight-bold"><br/>' + data.message + '<br/>&nbsp;</td></tr>');
                return false;
            }

            let resultados = data.object.resultado;
            let append = '';

            $('.resultados-mostrados').html(resultados.length);
            $('.resultados-totales').html(data.object.total);
            $('#total').html(data.object.total);
            $('.table tbody').html('');
            $('.div-paginacion').html('');

            if ($('select[name="registros"]').val() != "") {
                $('.div-paginacion').html(data.object.pagination);
            }

            resultados.forEach(item => {

                append += `
                    <tr>
                        <td class="has-text-centered has-text-grey-light">${item.id}</td>
                        <td class="has-text-centered">${item.action}</td>
                        <td>${item.administrator}</td>
                        <td>${item.client}</td>
                        <td>${item.project}</td>
                        <td class="has-text-centered">${item.ip}</td>
                        <td>${item.user_agent}</td>
                        <td class="has-text-centered">${item.created_at}</td>
                    </tr>
                `;

            });

            $('.table tbody').html(append);

        };

        $.ajax({
            type: "POST",
            url: formUrl,
            dataType: "JSON",
            data: formData,
            success: callback,
            error: function(x, t, e) {
                $('.resultados-mostrados').html('0');
                $('.resultados-totales').html('0');
                $('#total').html('0');
                showToastify('error', x.responseJSON.message);
            }
        });

        return false;

    }
</script>

<form id="form-busqueda" class="hz-form-box">

    <div class="columns is-multiline">

        <div class="column">
            <label class="hz-field-label">Acción</label>
            <div class="select is-small is-fullwidth">
                <select name="action">
                    <option value="">[ Todas ]</option>
                    <?php foreach (($actions ?? []) as $k => $v) { ?>
                        <option value="<?= esc($k) ?>"><?= esc($v) ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="column">
            <label class="hz-field-label">IP</label>
            <input class="input is-small" type="text" name="ip" placeholder="IP">
        </div>

        <div class="column">
            <label class="hz-field-label">Usuario</label>
            <div class="select is-small is-fullwidth">
                <select name="id_administrator">
                    <option value="">[ Todos ]</option>
                    <?php foreach (($administrators ?? []) as $administrator) { ?>
                        <option value="<?= $administrator->id ?>"><?= esc($administrator->name . ' ' . $administrator->surname) ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="column">
            <label class="hz-field-label">Cliente</label>
            <div class="select is-small is-fullwidth">
                <select name="id_client">
                    <option value="">[ Todos ]</option>
                    <?php foreach (($clients ?? []) as $client) { ?>
                        <option value="<?= $client->id ?>"><?= esc($client->name) ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="column">
            <label class="hz-field-label">Proyecto</label>
            <div class="select is-small is-fullwidth">
                <select name="id_project">
                    <option value="">[ Todos ]</option>
                    <?php foreach (($projects ?? []) as $project) { ?>
                        <option value="<?= $project->id ?>"><?= esc($project->title) ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="column is-narrow">
            <label class="hz-field-label">Ordenar por</label>
            <div class="select is-small is-fullwidth">
                <select id="f-orderBy" name="orderBy">
                    <option value="created_at" selected>Fecha</option>
                    <option value="action">Acción</option>
                    <option value="id">ID</option>
                </select>
            </div>
        </div>

        <div class="column is-narrow">
            <label class="hz-field-label">Sentido</label>
            <div class="select is-small is-fullwidth">
                <select id="f-orderSort" name="orderSort">
                    <option value="DESC" selected>DESC</option>
                    <option value="ASC">ASC</option>
                </select>
            </div>
        </div>

        <div class="column is-narrow">
            <label class="hz-field-label">Registros</label>
            <div class="select is-small is-fullwidth">
                <select id="f-registros" name="registros">
                    <?php foreach (\App\Helpers\Filter::$pagination as $k => $v): ?>
                        <option value="<?= $k ?>"><?= $v ?></option>
                    <?php endforeach ?>
                    <option value="">[ Todos ]</option>
                </select>
            </div>
        </div>

        <div class="column is-narrow mt-5">
            <a class="button is-small is-primary" onclick="javascript:buscar();" title="Buscar"><span class="icon"><i class="fas fa-search"></i></span></a>
            <a class="button is-small" onclick="javascript:restablecer_filtros();" title="Restablecer filtros"><span class="icon"><i class="fas fa-sync"></i></span></a>
        </div>
    </div>
</form>

<article class="hz-card is-flush">

    <div class="block p-5">
        <h2 class="hz-card-title">Auditoría <span class="hz-tag is-muted ml-2" id="total"></span></h2>
    </div>

    <div class="table-container">
        <table class="table is-fullwidth is-striped is-hoverable is-vcentered is-narrow hz-table">
            <thead>
                <tr>
                    <th class="has-text-centered">Id</th>
                    <th class="has-text-centered">Acción</th>
                    <th>Usuario</th>
                    <th>Cliente</th>
                    <th>Proyecto</th>
                    <th class="has-text-centered">IP</th>
                    <th>User agent</th>
                    <th class="has-text-centered">Fecha</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <div class="hz-table-footer">
        <div>Mostrando <span class="resultados-mostrados has-text-weight-bold">0</span> de <span class="resultados-totales has-text-weight-bold">0</span> resultado(s)</div>
        <div class="div-paginacion"></div>
    </div>

</article>
