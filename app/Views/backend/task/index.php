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
                        <td class="has-text-centered"><input type="checkbox" name="id[]" value="${item.id}" /></td>
                        <td class="has-text-centered has-text-grey-light">${item.id}</td>
                        <td class="has-text-centered">${item.tag}</td>
                        <td>${item.title}</td>
                        <td>${item.project_name}</td>
                        <td class="has-text-centered">${item.type}</td>
                        <td class="has-text-centered">${item.priority}</td>
                        <td class="has-text-centered">${item.status}</td>
                        <td class="has-text-centered">${item.minutes}</td>
                        <td>${item.actions}</td>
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

        <div class="column is-1">
            <label class="hz-field-label">Etiqueta</label>
            <input class="input is-small" type="text" name="tag" placeholder="Etiqueta">
        </div>

        <div class="column">
            <label class="hz-field-label">Título</label>
            <input class="input is-small" type="text" name="title" placeholder="Título">
        </div>       

        <?php if (!empty($projects)): ?>
            <div class="column is-narrow">
                <label class="hz-field-label">Proyecto</label>
                <div class="select is-small is-fullwidth">
                    <select name="id_project">
                        <option value="">[ Todos ]</option>
                        <?php foreach ($projects as $project) { ?>
                            <option value="<?= $project->id ?>"><?= esc($project->title) ?><?= !empty($project->client_name) ? ' [' . esc($project->client_name) . ']' : '' ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        <?php endif; ?>

        <div class="column is-narrow">
            <label class="hz-field-label">Tipo</label>
            <div class="select is-small is-fullwidth">
                <select name="type">
                    <option value="">[ Todos ]</option>
                    <?php foreach (\App\Models\TaskModel::$type as $k => $v) { ?>
                        <option value="<?= $k ?>"><?= $v ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="column is-narrow">
            <label class="hz-field-label">Prioridad</label>
            <div class="select is-small is-fullwidth">
                <select name="priority">
                    <option value="">[ Todos ]</option>
                    <?php foreach (\App\Models\TaskModel::$priority as $k => $v) { ?>
                        <option value="<?= $k ?>"><?= $v ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="column is-narrow">
            <label class="hz-field-label">Estado</label>
            <div class="select is-small is-fullwidth">
                <select name="status">
                    <option value="">[ Todos ]</option>
                    <?php foreach (\App\Models\TaskModel::$status as $k => $v) { ?>
                        <option value="<?= $k ?>"><?= $v ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="column is-narrow">
            <label class="hz-field-label">Ordenar por</label>
            <div class="select is-small is-fullwidth">
                <select id="f-orderBy" name="orderBy">
                    <option value="title">Título</option>
                    <option value="priority">Prioridad</option>
                    <option value="type">Tipo</option>
                    <option value="status">Estado</option>
                    <option value="minutes">Minutos</option>
                    <option value="id" selected>ID</option>
                </select>
            </div>
        </div>

        <div class="column is-narrow">
            <label class="hz-field-label">Sentido</label>
            <div class="select is-small is-fullwidth">
                <select id="f-orderSort" name="orderSort">
                    <option value="ASC">ASC</option>
                    <option value="DESC" selected>DESC</option>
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
        <div class="columns">
            <div class="column">
                <h2 class="hz-card-title">Tareas <span class="hz-tag is-muted ml-2" id="total"></span></h2>
            </div>
            <div class="column">
                <div class="buttons is-right">
                    <a class="button is-small is-primary" href="<?= base_url('tasks/new/') ?>"><span class="icon"><i class="fa-solid fa-plus"></i></span><span>Nueva tarea</span></a>
                    <a class="button is-small is-light is-danger" onclick="eliminar_masivo()"><span class="icon"><i class="fa-regular fa-trash-can"></i></span><span>Eliminar selección</span></a>
                </div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <table class="table is-fullwidth is-striped is-hoverable is-vcentered is-narrow hz-table">
            <thead>
                <tr>
                    <th class="has-text-centered"><input type="checkbox" name="selectAll" /></th>
                    <th class="has-text-centered">Id</th>
                    <th class="has-text-centered">Etiqueta</th>
                    <th>Tarea</th>
                    <th>Proyecto</th>
                    <th class="has-text-centered">Tipo</th>
                    <th class="has-text-centered">Prioridad</th>
                    <th class="has-text-centered">Estado</th>
                    <th class="has-text-centered">Minutos</th>
                    <th></th>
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
