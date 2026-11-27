<?php
/** Página 404 con el estilo visual de Horizon. */
$title = 'Página no encontrada';
?>
<div class="hz-auth">
    <section class="has-text-centered">
        <div style="font-size:7rem;line-height:1;font-weight:800;color:#c7d0e0;">404</div>
        <h1 class="hz-page-title mb-3">Página no encontrada</h1>
        <p class="hz-card-subtitle mx-auto mb-5" style="max-width:420px;">
            La página que buscas no existe o ha sido movida.
        </p>
        <a class="button is-primary is-medium" href="<?= base_url('admin') ?>">
            <i class="fa-solid fa-house mr-2"></i>Volver al dashboard
        </a>
    </section>
</div>
