<?php

/**
 * Imprime el contenido de una variable de forma legible
 * @param array|object $arr
 * @return void
 * @author Juampe Ruiz
 * @version 1.0
 */
function pre(array|object $arr): void {
    echo "<pre>";
    print_r($arr);
    echo "</pre>";
}

/**
 * Imprime el contenido de una variable de forma legible y termina la ejecución
 * @param array|object $arr
 * @return void
 * @author Juampe Ruiz
 * @version 1.0
 */
function preend(array|object $arr): void
{
    echo "<pre>";
    print_r($arr);
    echo "</pre>";
    exit;
}

/**
 * Función que genera un token aleatorio con la $longitud indicada
 * @param int $length Longitud del token generado
 * @return string Token generado
 * @author Juampe Ruiz
 * @version 1.0
 */
function randomToken(int $length): string
{
    $caracteres = array_merge(range(0, 9), range('a', 'z'), range('A', 'Z'));
    $token = '';
    for ($i = 0; $i < $length; $i++) {
        $token .= $caracteres[mt_rand(0, count($caracteres) - 1)];
    }
    return $token;
}

/**
 * Valida un IBAN
 * @param string $iban
 * @return bool
 * @author Juampe Ruiz
 * @version 1.0
 */
function checkIBAN(string $iban): bool
{

    // convertimos a mayúsculas la cadena, y eliminamos espacios en blanco
    $iban = strtoupper(str_replace(' ', '', $iban));

    // array de códigos de paises
    $paises = array('AL' => 28, 'AD' => 24, 'AT' => 20, 'AZ' => 28, 'BH' => 22, 'BE' => 16, 'BA' => 20, 'BR' => 29, 'BG' => 22, 'CR' => 21, 'HR' => 21, 'CY' => 28, 'CZ' => 24, 'DK' => 18, 'DO' => 28, 'EE' => 20, 'FO' => 18, 'FI' => 18, 'FR' => 27, 'GE' => 22, 'DE' => 22, 'GI' => 23, 'GR' => 27, 'GL' => 18, 'GT' => 28, 'HU' => 28, 'IS' => 26, 'IE' => 22, 'IL' => 23, 'IT' => 27, 'JO' => 30, 'KZ' => 20, 'KW' => 30, 'LV' => 21, 'LB' => 28, 'LI' => 21, 'LT' => 20, 'LU' => 20, 'MK' => 19, 'MT' => 31, 'MR' => 27, 'MU' => 30, 'MC' => 27, 'MD' => 24, 'ME' => 22, 'NL' => 18, 'NO' => 15, 'PK' => 24, 'PS' => 29, 'PL' => 28, 'PT' => 25, 'QA' => 29, 'RO' => 24, 'SM' => 27, 'SA' => 24, 'RS' => 22, 'SK' => 24, 'SI' => 19, 'ES' => 24, 'SE' => 24, 'CH' => 21, 'TN' => 24, 'TR' => 26, 'AE' => 23, 'GB' => 22, 'VG' => 24);

    // array de valores de las letras
    $letras = array('A' => 10, 'B' => 11, 'C' => 12, 'D' => 13, 'E' => 14, 'F' => 15, 'G' => 16, 'H' => 17, 'I' => 18, 'J' => 19, 'K' => 20, 'L' => 21, 'M' => 22, 'N' => 23, 'O' => 24, 'P' => 25, 'Q' => 26, 'R' => 27, 'S' => 28, 'T' => 29, 'U' => 30, 'V' => 31, 'W' => 32, 'X' => 33, 'Y' => 34, 'Z' => 35);

    // Si el código del país, coincide con la cantidad de caracteres introducidos en el IBAN, entra en el primer paso de la validación
    if (strlen($iban) == $paises[substr($iban, 0, 2)]) {

        $MovedChar = substr($iban, 4) . substr($iban, 0, 4);

        $MovedCharArray = str_split($MovedChar);
        $NewString = "";

        foreach ($MovedCharArray as $key => $value) {

            if (!is_numeric($MovedCharArray[$key])) {
                $MovedCharArray[$key] = $letras[$MovedCharArray[$key]];
            }

            $NewString .= $MovedCharArray[$key];
        }

        if (bcmod($NewString, 97) == 1) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}

/**
 * Comprueba la validez de un DNI/NIF español
 * @author Juampe Ruiz
 * @version 1.0
 * @param string $valor DNI a comprobar
 * @return boolean resultado de la validación
 */
function checkIdCard(string $valor): bool
{

    try {

        // Si la longitud no es de 9 caracteres
        if (strlen($valor) != 9) {
            throw new exception('La longitud del DNI/NIE no es correcta');
        }

        $cadena = strtoupper($valor);
        $letra = substr($cadena, -1, 1);
        $numero = substr($cadena, 0, 8);

        // Si es un NIE hay que cambiar la primera letra por 0, 1 ó 2 dependiendo de si es X, Y o Z.
        $numero = str_replace(array('X', 'Y', 'Z'), array(0, 1, 2), $numero);

        $modulo = ((int) $numero) % 23;
        $letras_validas = "TRWAGMYFPDXBNJZSQVHLCKE";
        $letra_correcta = substr($letras_validas, $modulo, 1);

        if ($letra_correcta != $letra) {
            return false;
        }

        return true;
    } catch (Exception $error) {
        return $error->getMessage();
    }
}

/**
 * Función para la comprobación de formato válido de un teléfono móvil español
 * @author Juampe Ruiz
 * @version 1.0
 * @param string $phone Número de teléfono
 * @return boolean Validez del número de teléfono móvil en el formato español
 */
function checkMobile(string $phone): bool
{

    if (!preg_match('/^\d{9}$/', $phone) || (intval($phone[0]) != 6 && intval($phone[0]) != 7)) {
        return false;
    }
    return true;
}