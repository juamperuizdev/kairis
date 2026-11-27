<?php
/** Vista de acceso. Maquetación estática: el formulario aún no envía datos. */
$title = 'Iniciar sesión';
?>
<div class="hz-auth">
    <section class="hz-auth-card">
        <div class="hz-auth-logo"><i class="fa-solid fa-k"></i></div>
        <h1 class="hz-card-title has-text-centered" style="font-size:1.75rem;">Iniciar sesión</h1>
        <p class="hz-card-subtitle has-text-centered mb-5">Introduce tu email y contraseña para acceder</p>

        <button class="button is-fullwidth is-light mb-4" type="button">
            <span class="icon"><i class="fa-brands fa-google"></i></span>
            <span>Continuar con Google</span>
        </button>

        <div class="hz-auth-divider mb-4">o</div>

        <form method="post" action="#" onsubmit="return false;">
            <div class="field">
                <label class="hz-field-label" for="login-email">Email</label>
                <p class="control has-icons-left">
                    <input class="input" id="login-email" type="email" name="email" placeholder="mail@ejemplo.com" required>
                    <span class="icon is-left"><i class="fa-regular fa-envelope"></i></span>
                </p>
            </div>
            <div class="field">
                <label class="hz-field-label" for="login-password">Contraseña</label>
                <p class="control has-icons-left">
                    <input class="input" id="login-password" type="password" name="password" placeholder="••••••••" required>
                    <span class="icon is-left"><i class="fa-solid fa-lock"></i></span>
                </p>
            </div>
            <div class="is-flex is-justify-content-space-between is-align-items-center mb-4">
                <label class="checkbox hz-card-subtitle">
                    <input type="checkbox"> Recordarme
                </label>
                <a class="is-size-7" href="#">¿Olvidaste tu contraseña?</a>
            </div>
            <button class="button is-primary is-fullwidth" type="submit">Entrar</button>
        </form>

        <p class="hz-card-subtitle has-text-centered mt-5">
            ¿No tienes cuenta? <a href="<?= base_url('admin/signup') ?>">Regístrate</a>
        </p>
    </section>
</div>
