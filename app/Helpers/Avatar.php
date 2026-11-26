<?php

namespace App\Helpers;

class Avatar
{

    /**
     * API DiceBear para la generación de avatares 
     * Documentación -> https://www.dicebear.com/how-to-use/http-api
     * @author Juampe Ruiz
     * @version 1.0
     * 
     * @param string $seed Semilla para la generación del avatar. Debería ser el nombre de la persona
     * @param int $size Tamaño de la imagen generada
     * @return string $avatar Etiqueta HTML de la imagen generada
     */
    public static function get($seed, $size = 512)
    {

        // Estilos para los avatares
        // Adventurer (https://www.dicebear.com/styles/adventurer)
        // Adventurer Neutral (https://www.dicebear.com/styles/adventurer-neutral)
        // Avataaars (https://www.dicebear.com/styles/avataaars)
        // Avataaars Neutral (https://www.dicebear.com/styles/avataaars-neutral)
        // Big Ears (https://www.dicebear.com/styles/big-ears)
        // Big Ears Neutral (https://www.dicebear.com/styles/big-ears-neutral)
        // Big Smile (https://www.dicebear.com/styles/big-smile)
        // Bottts (https://www.dicebear.com/styles/bottts)
        // Bottts Neutral (https://www.dicebear.com/styles/bottts-neutral)
        // Croodles (https://www.dicebear.com/styles/croodles)
        // Croodles Neutral (https://www.dicebear.com/styles/croodles-neutral)
        // Fun Emoji (https://www.dicebear.com/styles/fun-emoji)
        // Icons (https://www.dicebear.com/styles/icons)
        // Identicon (https://www.dicebear.com/styles/identicon)
        // Initials (https://www.dicebear.com/styles/initials)
        // Lorelei (https://www.dicebear.com/styles/lorelei)
        // Lorelei Neutral (https://www.dicebear.com/styles/lorelei-neutral)
        // Micah (https://www.dicebear.com/styles/micah)
        // Miniavs (https://www.dicebear.com/styles/miniavs)
        // Open Peeps (https://www.dicebear.com/styles/open-peeps)
        // Personas (https://www.dicebear.com/styles/personas)
        // Pixel Art (https://www.dicebear.com/styles/pixel-art)
        // Pixel Art Neutral (https://www.dicebear.com/styles/pixel-art-neutral)
        // Shapes (https://www.dicebear.com/styles/shapes)
        // Thumbs (https://www.dicebear.com/styles/thumbs)

        // Formato de la imagen (svg, png, jpg)
        $format = 'svg';

        // Selección del estilo para la generación
        //$style = 'initials';
        $style = 'identicon';

        // Opciones para la generación (consultar la documentación)
        // Flip (Boolean) Rotación horizontal de la imagen (Default false)
        $flip = 'none';

        // Rotate (Integer) Rotación en grados de la imagen (0, 90, 180, 270) (Default 0)
        $rotate = 0;

        // Scale (Integer) Escala de la imagen generada (0-10) (Default 1)
        $scale = 1;

        // Radius (Integer) Radio de los bordes de la imagen (0-50) (Default 0)
        $borderRadius = 0;

        // Size (Integer) Tamaño de la imagen generada (1-x)
        $size = $size;

        // backgroundColor (Array) Puede ser 'transparent' o el código HTML sin la almohadilla (ej: ff00cc)
        $backgroundColor = '2323FF';

        // backgroundType (Array) Tipo de background, puede ser 'solid' o 'gradientLinear'
        $backgroundType = 'solid';

        // Fill mode for the color gradient. Only visible when multiple color stops are used.
        $backgroundColorFill = 'solid';

        // Hex color value(s). If multiple values are given, the PRNG picks one.
        $rowColor = 'FFFFFF';

        // Colors
        // $shape1color = '9D4D7A';
        // $shape2color = '3299CD';
        // $shape3color = 'EFECE7';

        // backgroundRotation (Array) Specify an array of two numbers for this option. The PRNG will generate a number between the two values, which will be used as the rotation degree. The rotation is only visible if backgroundType is set to ['gradientLinear']. 
        // $backgroundRotation = '45,90';

        // translateX (Integer) Desplazamiento horizontal del contenido (-100 - 100) (Default 0)
        $translateX = 0;

        // translateY (Integer) Desplazamiento vertical del contenido (-100 - 100) (Default 0)
        $translateY = 0;

        // clip (Boolean)
        $clip = 'true';

        // randomizeIds (Boolean) This option randomize the IDs in the generated SVG / XML. This can be useful for example if the avatars are included directly in the HTML and you want to avoid ID collisions. 
        $randomizeIds = 'true';

        // Componemos el elemento HTML completo con el avatar
        $avatar = '<img width="' . $size . '" class="image avatar" src="https://api.dicebear.com/10.x/' . $style . '/' . $format
            . '?seed=' . $seed
            . '&flip=' . $flip
            . '&rotate=' . $rotate
            . '&scale=' . $scale
            . '&borderRadius=' . $borderRadius
            . '&size=' . $size
            . '&rowColor=' . $rowColor
            . '&backgroundColor=' . $backgroundColor
            . '&backgroundType=' . $backgroundType
            //.'&backgroundRotation='.$backgroundRotation
            . '&backgroundColorFill=' . $backgroundColorFill
            //.'&shape1Color='.$shape1color . ',' . $shape2color . ',' . $shape3color
            //.'&shape2Color='.$shape2color . ',' . $shape2color . ',' . $shape3color
            //.'&shape3Color='.$shape3color . ',' . $shape2color . ',' . $shape3color
            . '&translateX=' . $translateX
            . '&translateY=' . $translateY
            . '&clip=' . $clip
            . '&randomizeIds=' . $randomizeIds
            . '">';

        return $avatar;
    }
}
