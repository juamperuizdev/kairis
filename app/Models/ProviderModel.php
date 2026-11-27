<?php

namespace App\Models;
use CodeIgniter\Model;

class ProviderModel extends Model
{
    
    protected $table = 'kr_provider';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'name',
        'description',
        'website',
        'two_factor_enabled',
        'image',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $skipValidation = false;

    protected $validationRules = [
        'name' => 'required|string|max_length[100]',
        'description' => 'permit_empty|string',
        'website' => 'permit_empty|string|max_length[100]',
        'two_factor_enabled' => 'permit_empty|in_list[0,1]',
        'image' => 'permit_empty|string|max_length[100]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'El nombre es obligatorio.',
            'string' => 'El nombre debe ser una cadena de texto.',
            'max_length' => 'El nombre no puede superar los 100 caracteres.',
        ],
        'description' => [
            'string' => 'La descripción debe ser una cadena de texto.',
        ],
        'website' => [
            'string' => 'La web debe ser una cadena de texto.',
            'max_length' => 'La web no puede superar los 100 caracteres.',
        ],
        'two_factor_enabled' => [
            'in_list' => 'El doble factor debe ser 0 (desactivado) o 1 (activado).',
        ],
        'image' => [
            'string' => 'La imagen debe ser una cadena de texto.',
            'max_length' => 'La imagen no puede superar los 100 caracteres.',
        ],
    ];
}
