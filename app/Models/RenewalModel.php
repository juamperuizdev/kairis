<?php

namespace App\Models;
use CodeIgniter\Model;

class RenewalModel extends Model
{
    
    protected $table = 'kr_renewal';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id_service',
        'status',
        'renewal_date',
        'renewal_amount',
        'renewal_notes',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = '';
    protected $skipValidation = false;

    protected $validationRules = [
        'id_service' => 'required|integer',
        'status' => 'permit_empty|in_list[PENDING,COMPLETED,CANCELLED]',
        'renewal_date' => 'permit_empty|valid_date[Y-m-d]',
        'renewal_amount' => 'permit_empty|decimal',
        'renewal_notes' => 'permit_empty|string',
    ];

    protected $validationMessages = [
        'id_service' => [
            'required' => 'El servicio es obligatorio.',
            'integer' => 'El identificador de servicio debe ser un número entero.',
        ],
        'status' => [
            'in_list' => 'El estado debe ser PENDING, COMPLETED o CANCELLED.',
        ],
        'renewal_date' => [
            'valid_date' => 'La fecha de renovación no es válida.',
        ],
        'renewal_amount' => [
            'decimal' => 'El importe debe ser un número decimal.',
        ],
        'renewal_notes' => [
            'string' => 'Las notas deben ser una cadena de texto.',
        ],
    ];

    public static array $status = [
        'PENDING' => 'Pendiente',
        'COMPLETED' => 'Completada',
        'CANCELLED' => 'Cancelada',
    ];

    public static array $status_tag = [
        'PENDING' => '<span class="tag is-fullwidth is-warning">Pendiente</span>',
        'COMPLETED' => '<span class="tag is-fullwidth is-success">Completada</span>',
        'CANCELLED' => '<span class="tag is-fullwidth is-danger">Cancelada</span>',
    ];
}
