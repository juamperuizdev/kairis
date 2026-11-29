<?php

namespace App\Helpers;

use App\Models\AuditModel;

class Audit
{

    /**
     * Registra una acción en la tabla de auditoría.
     * @param string $action Código de la acción, véase AuditModel::$action
     * @param int|null $idAdministrator Identificador del administrador relacionado
     * @param int|null $idClient Identificador del cliente relacionado
     * @param int|null $idProject Identificador del proyecto relacionado
     * @return bool Resultado de la inserción
     * @author Juampe Ruiz
     * @version 1.0
     */
    public static function register(
        string $action,
        ?int $idAdministrator = null,
        ?int $idClient = null,
        ?int $idProject = null
    ): bool {
        try {

            $datos = [
                'id_administrator' => $idAdministrator ?? session('administrator')?->id,
                'id_client' => $idClient,
                'id_project' => $idProject,
                'action' => $action,
                'ip' => mb_substr((string) request()->getIPAddress(), 0, 15),
                'user_agent' => mb_substr(request()->getUserAgent()->getAgentString(), 0, 300),
            ];

            return (bool) (new AuditModel())->insert($datos);
        } catch (\Throwable $e) {
            // La auditoría no debe interrumpir la acción que se está registrando.
            log_message('error', 'Error al registrar auditoría: ' . $e->getMessage());
            return false;
        }
    }
}
