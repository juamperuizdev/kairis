<?php

namespace App\Models;
use CodeIgniter\Model;

class TaskModel extends Model
{
    
    protected $table = 'kr_task';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id_project',
        'id_administrator',
        'status',
        'type',
        'github_issue_id',
        'priority',
        'tag',
        'title',
        'description',
        'notes_md',
        'minutes',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $skipValidation = false;

    protected $validationRules = [
        'id_project' => 'permit_empty|integer',
        'id_administrator' => 'permit_empty|integer',
        'status' => 'permit_empty|in_list[PENDING,PROCESS,FINISHED]',
        'type' => 'permit_empty|in_list[TASK,INCIDENT,MAINTENANCE,IMPROVEMENT,OTHER]',
        'github_issue_id' => 'permit_empty|integer',
        'priority' => 'permit_empty|in_list[LOW,MEDIUM,HIGH,CRITICAL]',
        'tag' => 'permit_empty|string|max_length[50]',
        'title' => 'required|string|max_length[100]',
        'description' => 'permit_empty|string',
        'notes_md' => 'permit_empty|string',
        'minutes' => 'permit_empty|integer|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'id_project' => [
            'integer' => 'El identificador de proyecto debe ser un número entero.',
        ],
        'id_administrator' => [
            'integer' => 'El identificador de administrador debe ser un número entero.',
        ],
        'status' => [
            'in_list' => 'El estado debe ser PENDING, PROCESS o FINISHED.',
        ],
        'type' => [
            'in_list' => 'El valor del tipo no es válido.',
        ],
        'github_issue_id' => [
            'integer' => 'El identificador de issue debe ser un número entero.',
        ],
        'priority' => [
            'in_list' => 'El valor de la prioridad no es válido.',
        ],
        'tag' => [
            'string' => 'La etiqueta debe ser una cadena de texto.',
            'max_length' => 'La etiqueta no puede superar los 50 caracteres.',
        ],
        'title' => [
            'required' => 'El título es obligatorio.',
            'string' => 'El título debe ser una cadena de texto.',
            'max_length' => 'El título no puede superar los 100 caracteres.',
        ],
        'description' => [
            'string' => 'La descripción debe ser una cadena de texto.',
        ],
        'notes_md' => [
            'string' => 'Las notas deben ser una cadena de texto.',
        ],
        'minutes' => [
            'integer' => 'Los minutos debe ser un número entero.',
            'greater_than_equal_to' => 'Los minutos no pueden ser negativos.',
        ],
    ];

    public static array $status = [
        'PENDING' => 'Pendiente',
        'PROCESS' => 'En curso',
        'FINISHED' => 'Finalizado',
    ];

    public static array $status_tag = [
        'PENDING' => '<span class="tag is-fullwidth is-warning">Pendiente</span>',
        'PROCESS' => '<span class="tag is-fullwidth is-info">En curso</span>',
        'FINISHED' => '<span class="tag is-fullwidth is-success">Finalizado</span>',
    ];

    public static array $type = [
        'TASK' => 'Tarea',
        'INCIDENT' => 'Incidencia',
        'MAINTENANCE' => 'Mantenimiento',
        'IMPROVEMENT' => 'Mejora',
        'OTHER' => 'Otro',
    ];

    public static array $type_tag = [
        'TASK' => '<span class="tag is-fullwidth is-primary">Tarea</span>',
        'INCIDENT' => '<span class="tag is-fullwidth is-danger">Incidencia</span>',
        'MAINTENANCE' => '<span class="tag is-fullwidth is-warning">Mantenimiento</span>',
        'IMPROVEMENT' => '<span class="tag is-fullwidth is-info">Mejora</span>',
        'OTHER' => '<span class="tag is-fullwidth is-muted">Otro</span>',
    ];

    public static array $priority = [
        'LOW' => 'Baja',
        'MEDIUM' => 'Media',
        'HIGH' => 'Alta',
        'CRITICAL' => 'Crítica',
    ];

    public static array $priority_tag = [
        'LOW' => '<span class="tag is-fullwidth is-muted">Baja</span>',
        'MEDIUM' => '<span class="tag is-fullwidth is-info">Media</span>',
        'HIGH' => '<span class="tag is-fullwidth is-warning">Alta</span>',
        'CRITICAL' => '<span class="tag is-fullwidth is-danger">Crítica</span>',
    ];

    /**
     * Obtiene todos los minutos documentados en tareas
     * @param string $from fecha de inicio de rango
     * @param string $to fecha de fin de rango
     * @param boolean $returnInHours si true, retorna los minutos en horas (dividido entre 60)
     * @return int|float resultado de la operación obtiene los minutos u horas documentadas
     */
    public function getCalculatedTime(string $from, string $to, bool $returnInHours = false): int|float
    {

        $row = $this->selectSum('minutes', 'total');
        if (!empty($from)) { $row->where('created_at >=', $from); }
        if (!empty($to)) { $row->where('created_at <=', $to); }
        $row->first();
        
        return $returnInHours ? $row->total / 60 : $row->total;
    }
}
