<?php

namespace App\Models;
use CodeIgniter\Model;

class ContactModel extends Model
{
    
    protected $table = 'kr_contact';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id_client',
        'name',
        'surname',
        'phone',
        'email',
        'notes_md',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $skipValidation = false;

    protected $validationRules = [
        'id_client' => 'permit_empty|integer',
        'name' => 'required|string|max_length[100]',
        'surname' => 'permit_empty|string|max_length[100]',
        'phone' => 'permit_empty|string|max_length[9]|regex_match[/^[0-9]{9}$/]',
        'email' => 'permit_empty|max_length[100]|valid_email',
        'notes_md' => 'permit_empty|string',
    ];

    protected $validationMessages = [
        'id_client' => [
            'integer' => 'El identificador de cliente debe ser un número entero.',
        ],
        'name' => [
            'required' => 'El nombre es obligatorio.',
            'string' => 'El nombre debe ser una cadena de texto.',
            'max_length' => 'El nombre no puede superar los 100 caracteres.',
        ],
        'surname' => [
            'string' => 'Los apellidos deben ser una cadena de texto.',
            'max_length' => 'Los apellidos no pueden superar los 100 caracteres.',
        ],
        'phone' => [
            'string' => 'El teléfono debe ser una cadena de texto.',
            'max_length' => 'El teléfono no puede superar los 9 caracteres.',
            'regex_match' => 'El teléfono debe tener 9 dígitos.',
        ],
        'email' => [
            'max_length' => 'El email no puede superar los 100 caracteres.',
            'valid_email' => 'El email no tiene un formato válido.',
        ],
        'notes_md' => [
            'string' => 'Las notas deben ser una cadena de texto.',
        ],
    ];
}
