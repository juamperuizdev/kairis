<?php
/**
 * Pie del backend: cierra <main class="hz-content"> y el resto de la
 * estructura abierta en header.php. Se usa por concatenación.
 */
?>
            </main>

            <footer class="hz-footer">
                <span>© <?= date('Y') ?> Kairis · CRM</span>
                <span class="ml-2 has-text-grey-light">|</span>
                <span class="ml-2">Interfaz basada en Horizon UI sobre Bulma</span>
            </footer>

        </div>

    </div>

</body>

</html>

<?= view('loader') ?>

<script>
    function testEmail() {

        let destino = '<?= session('administrator')->email ?>';
        let callback = function(data, textStatus) {

            $('#modal-loader').removeClass('is-active');

            if (data.status) {
                showToastify('success', data.message);
            } else {
                showToastify('error', data.message);
            }
        };

        if (confirm('Esta función enviará un email de prueba a la dirección de email: ' + destino + '. ¿Desea continuar?') == true) {
            ajax();
        }

        function ajax() {

            $('#modal-loader').addClass('is-active');

            $.ajax({
                type: "POST",
                url: '<?= base_url('test/email') ?>',
                dataType: "JSON",
                data: {
                    email: destino
                },
                success: callback,
                error: function(x, t, e) {
                    $('#modal-loader').removeClass('is-active');
                    showToastify('error', x.responseJSON.message);
                }
            });
        }

    }
</script>