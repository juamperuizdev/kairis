<?php

namespace App\Models;
use CodeIgniter\Model;

class ProjectModel extends Model
{
    
    protected $table = 'kr_project';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id_client',
        'status',
        'title',
        'description',
        'start_date',
        'end_date',
        'percentage',
        'budget',
        'hourly_rate',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $skipValidation = false;

    protected $validationRules = [
        'id_client' => 'permit_empty|integer',
        'status' => 'permit_empty|in_list[PENDING,PROCESS,FINISHED,PAID]',
        'title' => 'required|string|max_length[100]',
        'description' => 'permit_empty|string',
        'start_date' => 'permit_empty|valid_date[Y-m-d]',
        'end_date' => 'permit_empty|valid_date[Y-m-d]',
        'percentage' => 'permit_empty|decimal',
        'budget' => 'permit_empty|decimal',
        'hourly_rate' => 'permit_empty|decimal',
    ];

    protected $validationMessages = [
        'id_client' => [
            'integer' => 'El identificador de cliente debe ser un número entero.',
        ],
        'status' => [
            'in_list' => 'El estado debe ser 0 (desactivado) o 1 (activado).',
        ],
        'title' => [
            'required' => 'El título es obligatorio.',
            'string' => 'El título debe ser una cadena de texto.',
            'max_length' => 'El título no puede superar los 100 caracteres.',
        ],
        'description' => [
            'string' => 'La descripción debe ser una cadena de texto.',
        ],
        'start_date' => [
            'valid_date' => 'La fecha de inicio no es válida.',
        ],
        'end_date' => [
            'valid_date' => 'La fecha de fin no es válida.',
        ],
        'percentage' => [
            'decimal' => 'El progreso debe ser un número decimal.',
        ],
        'budget' => [
            'decimal' => 'El presupuesto debe ser un número decimal.',
        ],
        'hourly_rate' => [
            'decimal' => 'La tarifa por hora debe ser un número decimal.',
        ],
    ];

    public static array $status = [
        'PENDING' => 'Pendiente',
        'PROCESS' => 'En curso',
        'FINISHED' => 'Finalizado',
        'PAID' => 'Pagado',
    ];

    public static array $status_tag = [
        'PENDING' => '<span class="tag is-fullwidth is-warning">Pendiente</span>',
        'PROCESS' => '<span class="tag is-fullwidth is-info">En curso</span>',
        'FINISHED' => '<span class="tag is-fullwidth is-primary">Finalizado</span>',
        'PAID' => '<span class="tag is-fullwidth is-success">Pagado</span>',
    ];
}
