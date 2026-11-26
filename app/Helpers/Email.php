<?php

namespace App\Helpers;

class Email
{

    /**
     * Función para el envío de notificaciones por email desde el portal de la sociedad
     * @param string $action Plantilla views/email/ par el envío de la notificación email
     * @param string $to Email destinatario
     * @param array $bcc Array de emails para envío en copia oculta
     * @param string $subject Asunto del email
     * @param array $adjuntos Archivo(s) adjuntos en el cuerpo del correo
     * @author Juampe Ruiz
     * @version 2.0
     */
    public static function send($action, $to, $bcc = [], $subject = null, $data = null, $adjuntos = [])
    {

        // Componemos el HTML de la notificación de email
        $data['subject'] = $subject;

        $body = view('mail/' . mb_strtolower($action), $data);
        if (!$body) {
            throw new \Exception('No se puede cargar la plantilla de mail: ' . $action);
        }

        // Llamada a la librería
        $email = \Config\Services::email();

        // Si estamos en entorno DEV entonces me lo mando a mí mismo
        if (getenv('CI_ENVIRONMENT') && getenv('CI_ENVIRONMENT') == 'development') {
            $to = getenv('email.fromEmail');
            $bcc = getenv('email.fromEmail');
        }

        // Configuración del correo
        $email->setFrom(getenv('email.fromEmail'), getenv('email.fromName'));
        $email->setReplyTo(getenv('email.fromEmail'), getenv('email.fromName'));
        $email->setTo($to);
        $email->setBCC($bcc);
        $email->setSubject($subject);

        // Establece las cabeceras para evitar ser marcado como SPAM
        $email->setHeader('List-Unsubscribe', '<mailto:' . getenv('email.fromEmail') . '?subject=Unsubscribe>');

        // Cuerpo del correo
        $email->setMessage($body);

        if ($adjuntos) {
            if (is_array($adjuntos)) {
                foreach ($adjuntos as $adj) {
                    $email->attach($adj['archivo'], 'attachment', $adj['nombre'], $adj['tipo']);
                }
            } else {
                $email->attach($adjuntos['archivo'], 'attachment', $adjuntos['nombre'], $adjuntos['tipo']);
            }
        }

        if ($email->send()) {

            // Reinicia el contenido de los adjuntos
            $email->clear(TRUE);
            return true;
        } else {

            // Reinicia el contenido de los adjuntos
            $error = $email->printDebugger();
            $email->clear(TRUE);
            return $error;
        }
    }
}
