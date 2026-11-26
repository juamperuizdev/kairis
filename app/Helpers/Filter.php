<?php

namespace App\Helpers;

class Filter
{

    public static $status = [
        1 => 'Activado',
        0 => 'Desactivado'
    ];

    public static $pagination = [
        50 => '50',
        100 => '100',
        250 => '250'
    ];

    public static $boolean = [
        0 => 'No',
        1 => 'Sí'
    ];
}
