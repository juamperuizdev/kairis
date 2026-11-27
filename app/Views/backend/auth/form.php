<!DOCTYPE html>
<html lang="es" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> · Kairis</title>
    <?= view('scripts') ?>
</head>

<body class="hz-auth-body">

    <div class="hz-auth">
        <section class="hz-auth-card">
            <div class="hz-auth-logo"><i class="fa-solid fa-k"></i></div>
            <h1 class="hz-card-title has-text-centered is-size-4">Iniciar sesión</h1>
            <p class="hz-card-subtitle has-text-centered mb-5">Introduce tu email y contraseña para acceder</p>

            <div class="hz-auth-divider mb-4">o</div>

            <form id="form">

                <div class="block">

                    <div class="field">
                        <label class="hz-field-label">Email</label>
                        <p class="control has-icons-left">
                            <input class="input" type="email" name="email" placeholder="Introduce tu E-Mail" required>
                            <span class="icon is-left"><i class="fa-regular fa-envelope"></i></span>
                        </p>
                    </div>
                    <div class="field">
                        <label class="hz-field-label">Contraseña</label>
                        <p class="control has-icons-left">
                            <input class="input" type="password" name="password" placeholder="Introduce tu contraseña" required>
                            <span class="icon is-left"><i class="fa-solid fa-lock"></i></span>
                        </p>
                    </div>

                </div>

                <div class="block">
                    <a class="button is-primary is-fullwidth btnAcceder" onclick="javascripty:login();"><span class="icon"><i class="fas fa-lock"></i></span> <span>Acceder</span></a>
                </div>

            </form>

            <p class="hz-card-subtitle has-text-centered mt-5">
                <a href="<?= base_url('recovery/') ?>">¿Olvidaste tu contraseña?</a>
            </p>

        </section>

    </div>

</body>

</html>

<script>
    $(function() {

        // Enviar el formulario de búsqueda al presionar la tecla Enter
        $('#form').on('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                login();
            }
        });

    });

    function login() {

        let form = $('#form').get(0);
        let formData = new FormData(form);

        // Comprobación de campos obligatorios
        var campos_vacios = $('#form .required').filter(function() {
            return $(this).val() === "";
        }).length;
        if (campos_vacios > 0) {
            showToastify('error', 'Faltan campos obligatorios');
            return false;
        }

        $('.btnAcceder').addClass('is-loading');

        let callback = function(data, textStatus) {

            $('.btnAcceder').removeClass('is-loading');
            if (!data.status) {
                showToastify('error', data.message);
                return false;
            }
            showToastify('success', data.message);
            setTimeout(function() {
                window.location.href = "<?= base_url('dashboard/') ?>";
            }, 500);

        };

        $.ajax({
            type: "POST",
            enctype: "multipart/form-data",
            processData: false,
            contentType: false,
            cache: false,
            url: "<?= base_url('login') ?>",
            dataType: "JSON",
            data: formData,
            success: callback,
            error: function(x, t, e) {
                $('.btnAcceder').removeClass('is-loading');
                showToastify('error', 'Error en la petición. Inténtelo de nuevo o póngase en contacto con el administrador');
            }
        });

        return false;

    }
</script>