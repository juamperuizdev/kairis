<?php
/** Vista de registro. Maquetación estática: el formulario aún no envía datos. */
$title = 'Registro';
?>
<div class="hz-auth">
    <section class="hz-auth-card">
        <div class="hz-auth-logo"><i class="fa-solid fa-k"></i></div>
        <h1 class="hz-card-title has-text-centered" style="font-size:1.75rem;">Crear cuenta</h1>
        <p class="hz-card-subtitle has-text-centered mb-5">Registro de nuevos administradores</p>

        <button class="button is-fullwidth is-light mb-4" type="button">
            <span class="icon"><i class="fa-brands fa-google"></i></span>
            <span>Continuar con Google</span>
        </button>

        <div class="hz-auth-divider mb-4">o</div>

        <form method="post" action="#" onsubmit="return false;">
            <div class="columns is-multiline is-mobile mb-0">
                <div class="column is-12">
                    <div class="field">
                        <label class="hz-field-label" for="signup-name">Nombre completo</label>
                        <input class="input" id="signup-name" type="text" name="name" placeholder="Tu nombre" required>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label class="hz-field-label" for="signup-email">Email</label>
                        <input class="input" id="signup-email" type="email" name="email" placeholder="mail@ejemplo.com" required>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label class="hz-field-label" for="signup-password">Contraseña</label>
                        <input class="input" id="signup-password" type="password" name="password" placeholder="Mínimo 8 caracteres" required>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label class="hz-field-label" for="signup-confirm">Confirmar contraseña</label>
                        <input class="input" id="signup-confirm" type="password" name="confirm" placeholder="Repite la contraseña" required>
                    </div>
                </div>
            </div>
            <label class="checkbox hz-card-subtitle mb-4 is-block">
                <input type="checkbox" required> Acepto los términos y condiciones
            </label>
            <button class="button is-primary is-fullwidth" type="submit">Crear cuenta</button>
        </form>

        <p class="hz-card-subtitle has-text-centered mt-5">
            ¿Ya tienes cuenta? <a href="<?= base_url('admin/signin') ?>">Inicia sesión</a>
        </p>
    </section>
</div>
