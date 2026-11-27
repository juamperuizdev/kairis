<?php $fecha = new DateTime(); ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= getenv('app.siteName') ?? '' ?></title>

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">

    <style>
        html {
            font-family: 'Google Sans', sans-serif;
            font-size: 1em;
        }

        a {
            color: #343434;
            text-decoration: none;
            font-weight: bold;
        }
    </style>

</head>

<body style="background-color: #f1f1f1; margin: 0; padding: 0; font-family: 'Google Sans', sans-serif; font-size: 1em;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse;">
        <tr>
            <td>
                <table align="center" border="0" cellpadding="0" cellspacing="0" width="700px" style="background-color: white; border-collapse: collapse;">

                    <tr>
                        <td style="text-align:center; padding-bottom: 30px;"><img width="200px" src="<?= base_url('public/assets/logo/sepd.svg') ?>" alt="<?= getenv('app.siteName') ?? '' ?>" /></td>
                    </tr>