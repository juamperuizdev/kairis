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
}
