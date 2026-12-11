<?php

namespace App\Models;
use CodeIgniter\Model;

class AuditModel extends Model
{
    
    protected $table = 'kr_audit';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id_administrator',
        'id_client',
        'id_project',
        'action',
        'ip',
        'user_agent',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = '';
    protected $skipValidation = false;

    protected $validationRules = [
        'id_administrator' => 'permit_empty|integer',
        'id_client' => 'permit_empty|integer',
        'id_project' => 'permit_empty|integer',
        'action' => 'permit_empty|string',
        'ip' => 'permit_empty|string|max_length[15]',
        'user_agent' => 'permit_empty|string|max_length[300]',
    ];

    protected $validationMessages = [
        'id_administrator' => [
            'integer' => 'El identificador de administrador debe ser un número entero.',
        ],
        'id_client' => [
            'integer' => 'El identificador de cliente debe ser un número entero.',
        ],
        'id_project' => [
            'integer' => 'El identificador de proyecto debe ser un número entero.',
        ],
        'action' => [
            'string' => 'La acción debe ser una cadena de texto.',
        ],
        'ip' => [
            'string' => 'La IP debe ser una cadena de texto.',
            'max_length' => 'La IP no puede superar los 15 caracteres.',
        ],
        'user_agent' => [
            'string' => 'El user agent debe ser una cadena de texto.',
            'max_length' => 'El user agent no puede superar los 300 caracteres.',
        ],
    ];

    /**
     * Códigos de acción registrados en la auditoría.
     */
    public static array $action = [
        'LOGIN' => 'Inicio de sesión',
        'LOGIN_FAILED' => 'Inicio de sesión incorrecto',
        'LOGIN_BLOCKED' => 'Intento de acceso con usuario bloqueado',
        'LOGOUT' => 'Cierre de sesión',
        'PASSWORD_RECOVERY_REQUEST' => 'Solicitud de recuperación de contraseña',
        'PASSWORD_RECOVERY_INVALID' => 'Token de recuperación no válido',
        'PASSWORD_RECOVERY_EXPIRED' => 'Token de recuperación caducado',
        'PASSWORD_RESET' => 'Cambio de contraseña mediante recuperación',
        'CLIENT_CREATE' => 'Alta de cliente',
        'CLIENT_UPDATE' => 'Actualización de cliente',
        'CLIENT_DELETE' => 'Eliminación de cliente',
        'CLIENT_IMAGE_DELETE' => 'Eliminación de imagen de cliente',
        'CONTACT_CREATE' => 'Alta de contacto',
        'CONTACT_UPDATE' => 'Actualización de contacto',
        'CONTACT_DELETE' => 'Eliminación de contacto',
        'PROJECT_CREATE' => 'Alta de proyecto',
        'PROJECT_UPDATE' => 'Actualización de proyecto',
        'PROJECT_DELETE' => 'Eliminación de proyecto',
        'TASK_CREATE' => 'Alta de tarea',
        'TASK_UPDATE' => 'Actualización de tarea',
        'TASK_DELETE' => 'Eliminación de tarea',
        'SERVICE_CREATE' => 'Alta de servicio',
        'SERVICE_UPDATE' => 'Actualización de servicio',
        'SERVICE_DELETE' => 'Eliminación de servicio',
        'RENEWAL_CREATE' => 'Alta de renovación',
        'RENEWAL_UPDATE' => 'Actualización de renovación',
        'RENEWAL_DELETE' => 'Eliminación de renovación',
    ];

    /**
     * Etiquetas visuales para los códigos de acción.
     */
    public static array $action_tag = [
        'LOGIN' => '<span class="hz-tag is-success">Inicio de sesión</span>',
        'LOGIN_FAILED' => '<span class="hz-tag is-danger">Inicio de sesión incorrecto</span>',
        'LOGIN_BLOCKED' => '<span class="hz-tag is-warning">Usuario bloqueado</span>',
        'LOGOUT' => '<span class="hz-tag is-muted">Cierre de sesión</span>',
        'PASSWORD_RECOVERY_REQUEST' => '<span class="hz-tag is-info">Solicitud de recuperación</span>',
        'PASSWORD_RECOVERY_INVALID' => '<span class="hz-tag is-warning">Token no válido</span>',
        'PASSWORD_RECOVERY_EXPIRED' => '<span class="hz-tag is-warning">Token caducado</span>',
        'PASSWORD_RESET' => '<span class="hz-tag is-primary">Contraseña restablecida</span>',
        'CLIENT_CREATE' => '<span class="hz-tag is-success">Alta de cliente</span>',
        'CLIENT_UPDATE' => '<span class="hz-tag is-info">Actualización de cliente</span>',
        'CLIENT_DELETE' => '<span class="hz-tag is-danger">Eliminación de cliente</span>',
        'CLIENT_IMAGE_DELETE' => '<span class="hz-tag is-warning">Eliminación de imagen de cliente</span>',
        'CONTACT_CREATE' => '<span class="hz-tag is-success">Alta de contacto</span>',
        'CONTACT_UPDATE' => '<span class="hz-tag is-info">Actualización de contacto</span>',
        'CONTACT_DELETE' => '<span class="hz-tag is-danger">Eliminación de contacto</span>',
        'PROJECT_CREATE' => '<span class="hz-tag is-success">Alta de proyecto</span>',
        'PROJECT_UPDATE' => '<span class="hz-tag is-info">Actualización de proyecto</span>',
        'PROJECT_DELETE' => '<span class="hz-tag is-danger">Eliminación de proyecto</span>',
        'TASK_CREATE' => '<span class="hz-tag is-success">Alta de tarea</span>',
        'TASK_UPDATE' => '<span class="hz-tag is-info">Actualización de tarea</span>',
        'TASK_DELETE' => '<span class="hz-tag is-danger">Eliminación de tarea</span>',
        'SERVICE_CREATE' => '<span class="hz-tag is-success">Alta de servicio</span>',
        'SERVICE_UPDATE' => '<span class="hz-tag is-info">Actualización de servicio</span>',
        'SERVICE_DELETE' => '<span class="hz-tag is-danger">Eliminación de servicio</span>',
        'RENEWAL_CREATE' => '<span class="hz-tag is-success">Alta de renovación</span>',
        'RENEWAL_UPDATE' => '<span class="hz-tag is-info">Actualización de renovación</span>',
        'RENEWAL_DELETE' => '<span class="hz-tag is-danger">Eliminación de renovación</span>',
    ];
}
