<?php

namespace App\Models;
use CodeIgniter\Model;

class ClientModel extends Model
{
    
    protected $table = 'kr_client';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id_administrator',
        'status',
        'vat_number',
        'name',
        'legal_name',
        'address',
        'location',
        'state',
        'zip',
        'phone',
        'email',
        'website',
        'notes_md',
        'image',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $skipValidation = false;

    protected $validationRules = [
        'id_administrator' => 'permit_empty|integer',
        'status' => 'permit_empty|in_list[0,1]',
        'vat_number' => 'permit_empty|string|max_length[9]',
        'name' => 'required|string|max_length[100]',
        'legal_name' => 'permit_empty|string|max_length[300]',
        'address' => 'permit_empty|string|max_length[300]',
        'location' => 'permit_empty|string|max_length[100]',
        'state' => 'permit_empty|string|max_length[100]',
        'zip' => 'permit_empty|string|max_length[5]',
        'phone' => 'permit_empty|string|max_length[9]|regex_match[/^[0-9]{9}$/]',
        'email' => 'permit_empty|max_length[100]|valid_email',
        'website' => 'permit_empty|string|max_length[100]',
        'notes_md' => 'permit_empty|string',
        'image' => 'permit_empty|string|max_length[100]',
    ];

    protected $validationMessages = [
        'id_administrator' => [
            'integer' => 'El identificador de administrador debe ser un número entero.',
        ],
        'status' => [
            'in_list' => 'El estado debe ser 0 (desactivado) o 1 (activado).',
        ],
        'vat_number' => [
            'string' => 'El NIF/CIF debe ser una cadena de texto.',
            'max_length' => 'El NIF/CIF no puede superar los 9 caracteres.',
        ],
        'name' => [
            'required' => 'El nombre es obligatorio.',
            'string' => 'El nombre debe ser una cadena de texto.',
            'max_length' => 'El nombre no puede superar los 100 caracteres.',
        ],
        'legal_name' => [
            'string' => 'La razón social debe ser una cadena de texto.',
            'max_length' => 'La razón social no puede superar los 300 caracteres.',
        ],
        'address' => [
            'string' => 'La dirección debe ser una cadena de texto.',
            'max_length' => 'La dirección no puede superar los 300 caracteres.',
        ],
        'location' => [
            'string' => 'La localidad debe ser una cadena de texto.',
            'max_length' => 'La localidad no puede superar los 100 caracteres.',
        ],
        'state' => [
            'string' => 'La provincia debe ser una cadena de texto.',
            'max_length' => 'La provincia no puede superar los 100 caracteres.',
        ],
        'zip' => [
            'string' => 'El código postal debe ser una cadena de texto.',
            'max_length' => 'El código postal no puede superar los 5 caracteres.',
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
        'website' => [
            'string' => 'La web debe ser una cadena de texto.',
            'max_length' => 'La web no puede superar los 100 caracteres.',
        ],
        'notes_md' => [
            'string' => 'Las notas deben ser una cadena de texto.',
        ],
        'image' => [
            'string' => 'La imagen debe ser una cadena de texto.',
            'max_length' => 'La imagen no puede superar los 100 caracteres.',
        ],
    ];
}
