<tr>
    <td style="padding:0 50px;">

        <?php if (!empty($subject)) { ?>
            <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1.5em; padding-bottom:20px;"><b><?= $subject ?></b></p>
        <?php } ?>

        <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1em; padding:0 50px;">Hola <?= $nombre ?? '' ?> <?= $apellidos ?? '' ?></p>

        <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1em; padding:0 50px;">Has solicitado recuperar tu contraseña en <?= getenv('app.siteName') ?? '' ?>.</p>

        <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1em; padding:0 50px 20px 50px;">Para restablecer tu contraseña, por favor, haz clic en el siguiente enlace:</p>

        <?php if (!empty($token)) { ?>
            <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1em; padding:0 50px;"><a style="background-color: #343434; color: white; padding: 10px 15px; border-radius: 6px; text-decoration: none;" href="<?= base_url("recovery/reset/{$token}") ?>">Restablecer mi contraseña</a></p>
        <?php } ?>

        <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1em; padding:50px 50px;"><b>Este enlace expirará en una hora por motivos de seguridad. Si no has solicitado esta recuperación, por favor, ignora este correo y tu contraseña permanecerá sin cambios.</b></p>

    </td>
</tr>