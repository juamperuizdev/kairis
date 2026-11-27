<tr>
    <td style="padding:0 50px;">

        <?php if (!empty($subject)) { ?>
            <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1.5em; padding-bottom:20px;"><b><?= $subject ?></b></p>
        <?php } ?>

        <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1em; padding:0 50px;">Hola <?= $nombre ?? '' ?> <?= $apellidos ?? '' ?></p>

        <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1em; padding:0 50px;">A continuación, te adjuntamos tus nuevas credenciales de acceso:</p>

        <?php if (!empty($password)) { ?>
            <p align="center" style="font-family: monospace, text-align:center; font-size: 1.5em; font-weight:bold; padding:20px 50px;"><?= $password ?></p>
        <?php } ?>

        <p align="center" style="font-family: 'Google Sans', sans-serif; text-align:center; font-size: 1em; padding:0 50px;"><b>Recuerda guardar tus credenciales en un lugar seguro.</b></p>

    </td>
</tr>