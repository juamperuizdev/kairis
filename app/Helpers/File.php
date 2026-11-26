<?php

namespace App\Helpers;

class File
{

    /**
     * Función para la subida de un elemento de manera individual
     * @param mixed $file Archivo que incluye el nombre que deberá llevar el archivo
     * @param string $destiny Destino de la subida
     * @param string $slug Nombre codificado del elemento
     * @param array $type Array de formatos admitidos para el archivo
     * @return mixed Nombre del archivo subido / Boolean false en caso de error
     * @author Juampe Ruiz
     * @version 2.0 Control de nombres seguros
     */
    public static function uploadSingle($file, $destiny, $slug = null, $type = MIXED_FILES)
    {

        $request = service('request');
        $file = $request->getFiles()[$file];

        // Comprobación de extensión
        if (!in_array($file->guessExtension(), $type)) {
            return false;
        }

        // Comprobamos si existe la carpeta destino
        if (!is_dir($destiny)) {
            mkdir($destiny, 0755, TRUE);
        }

        // Movemos a carpeta destino con renombre si viene $slug
        if (isset($slug) && $slug != null) {
            if (!$file->move($destiny, $slug . '.' . $file->guessExtension())) {
                return false;
            }
        } else {

            $originalName = pathinfo($file->getName(), PATHINFO_FILENAME);
            $extension = $file->getExtension();
            $secureName = mb_url_title($originalName, '-', true) . '.' . $extension;

            if (!$file->move($destiny, $secureName)) {
                return false;
            }
        }

        return $file->getName();
    }

    /**
     * Función para la subida de varios elementos
     * @param mixed $files Archivos que incluye el nombre que deberá llevar el archivo
     * @param string $destiny Destino de la subida
     * @param string $slug Nombre codificado del elemento
     * @param array $type Array de formatos admitidos para el archivo
     * @return mixed Nombre del archivo subido / Boolean false en caso de error
     * @author Juampe Ruiz
     * @version 2.0 Control de nombres seguros
     */
    public static function uploadMultiple($files, $destiny, $slug = null, $type = MIXED_FILES)
    {

        $request = service('request');
        $files = $request->getFiles()[$files];
        $arrayFiles = [];

        foreach ($files as $file) {

            // Comprobación de extensión
            if (!in_array($file->guessExtension(), $type)) {
                return false;
            }

            // Comprobamos si existe la carpeta destino
            if (!is_dir($destiny)) {
                mkdir($destiny, 0755, TRUE);
            }

            // Movemos a carpeta destino con renombre si viene $slug
            if (isset($slug) && $slug != null) {
                if (!$file->move($destiny, $slug . '.' . $file->guessExtension())) {
                    return false;
                }
            } else {

                //$nombre = $file->getName();
                //$tipo = $file->getMimeType();
                //$nombre = mb_url_title($file->getName(), '-', true);

                $originalName = pathinfo($file->getName(), PATHINFO_FILENAME);
                $extension = $file->getExtension();
                $secureName = mb_url_title($originalName, '-', true) . '.' . $extension;

                if (!$file->move($destiny, $secureName)) {
                    return false;
                }
                $arrayFiles[] = $secureName;
            }
        }

        return json_encode($arrayFiles);
    }
}
