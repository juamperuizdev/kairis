<?php

namespace App\Models;
use CodeIgniter\Model;

class ServiceModel extends Model
{
    
    protected $table = 'kr_service';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id_client',
        'id_project',
        'id_provider',
        'status',
        'type',
        'price',
        'billing_cycle',
        'auto_renew_enabled',
        'renew_alert',
        'name',
        'description',
        'notes_md',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $skipValidation = false;

    protected $validationRules = [
        'id_client' => 'permit_empty|integer',
        'id_project' => 'permit_empty|integer',
        'id_provider' => 'permit_empty|integer',
        'status' => 'permit_empty|in_list[ACTIVE,INACTIVE,EXPIRED]',
        'type' => 'permit_empty|in_list[DOMAIN,SERVER,MAINTENANCE]',
        'price' => 'permit_empty|decimal',
        'billing_cycle' => 'permit_empty|in_list[MONTHLY,BIMONTHLY,ANNUAL,ONE_TIME]',
        'auto_renew_enabled' => 'permit_empty|in_list[0,1]',
        'renew_alert' => 'permit_empty|in_list[0,1]',
        'name' => 'required|string|max_length[100]',
        'description' => 'permit_empty|string',
        'notes_md' => 'permit_empty|string',
    ];

    protected $validationMessages = [
        'id_client' => [
            'integer' => 'El identificador de cliente debe ser un número entero.',
        ],
        'id_project' => [
            'integer' => 'El identificador de proyecto debe ser un número entero.',
        ],
        'id_provider' => [
            'integer' => 'El identificador de proveedor debe ser un número entero.',
        ],
        'status' => [
            'in_list' => 'El estado debe ser 0 (desactivado) o 1 (activado).',
        ],
        'type' => [
            'in_list' => 'El valor del tipo no es válido.',
        ],
        'price' => [
            'decimal' => 'El precio debe ser un número decimal.',
        ],
        'billing_cycle' => [
            'in_list' => 'El valor del ciclo de facturación no es válido.',
        ],
        'auto_renew_enabled' => [
            'in_list' => 'La autorenovación debe ser 0 (desactivada) o 1 (activada).',
        ],
        'renew_alert' => [
            'in_list' => 'La alerta debe ser 0 (desactivada) o 1 (activada).',
        ],
        'name' => [
            'required' => 'El nombre es obligatorio.',
            'string' => 'El nombre debe ser una cadena de texto.',
            'max_length' => 'El nombre no puede superar los 100 caracteres.',
        ],
        'description' => [
            'string' => 'La descripción debe ser una cadena de texto.',
        ],
        'notes_md' => [
            'string' => 'Las notas deben ser una cadena de texto.',
        ],
    ];

    public static array $status = [
        'ACTIVE' => 'Activo',
        'INACTIVE' => 'Inactivo',
        'EXPIRED' => 'Caducado',
    ];

    public static array $status_tag = [
        'ACTIVE' => '<span class="tag is-fullwidth is-success">Activo</span>',
        'INACTIVE' => '<span class="tag is-fullwidth is-muted">Inactivo</span>',
        'EXPIRED' => '<span class="tag is-fullwidth is-danger">Caducado</span>',
    ];

    public static array $type = [
        'DOMAIN' => 'Dominio',
        'SERVER' => 'Servidor',
        'MAINTENANCE' => 'Mantenimiento',
    ];

    public static array $type_tag = [
        'DOMAIN' => '<span class="tag is-fullwidth is-primary">Dominio</span>',
        'SERVER' => '<span class="tag is-fullwidth is-info">Servidor</span>',
        'MAINTENANCE' => '<span class="tag is-fullwidth is-warning">Mantenimiento</span>',
    ];

    public static array $billing_cycle = [
        'MONTHLY' => 'Mensual',
        'BIMONTHLY' => 'Bimestral',
        'ANNUAL' => 'Anual',
        'ONE_TIME' => 'Pago único',
    ];

    public static array $billing_cycle_tag = [
        'MONTHLY' => '<span class="tag is-fullwidth is-info">Mensual</span>',
        'BIMONTHLY' => '<span class="tag is-fullwidth is-info">Bimestral</span>',
        'ANNUAL' => '<span class="tag is-fullwidth is-primary">Anual</span>',
        'ONE_TIME' => '<span class="tag is-fullwidth is-muted">Pago único</span>',
    ];
}
