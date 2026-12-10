<?php

namespace App\Controllers\Cron;

use App\Controllers\BaseController;

/**
 * Tareas programadas de ejecución diaria.
 *
 * Este controlador está pensado para invocarse desde CLI o desde una ruta
 * protegida por token. No debe exponerse públicamente sin autenticación.
 *
 * @author Juampe Ruiz
 * @version 1.0
 */
class Daily extends BaseController
{

    /**
     * Envía recordatorios de renovaciones próximas a los administradores activos.
     *
     * Lógica prevista:
     * - Ejecutar una vez al día a la hora acordada.
     * - Buscar renovaciones con estado PENDING cuya renewal_date esté a 7, 3 o 0 días.
     * - Solo se avisa de renovaciones cuyo servicio esté activo.
     * - Enviar un email a los administradores activos (status = 1, role = ADMIN).
     * - No se persiste el aviso en base de datos: al ejecutarse una sola vez al día,
     *   cada renovación coincide exactamente con cada uno de los tres hitos.
     *
     * @return void
     * @author Juampe Ruiz
     * @version 1.0
     */
    public function renewalReminder(): void
    {
        // Pendiente de implementación.
    }
}
