<?php

namespace App\Models;
use CodeIgniter\Model;

class AdministratorModel extends Model
{
    
    protected $table = 'kr_administrator';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'status',
        'name',
        'surname',
        'phone',
        'email',
        'password',
        'login_tries',
        'login_last',
        'role',
        'avatar',
        'recovery_token',
        'recovery_request',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $skipValidation = false;

    protected $validationRules = [
        'id' => 'permit_empty|integer',
        'status' => 'permit_empty|in_list[0,1]',
        'name' => 'required|string|max_length[100]',
        'surname' => 'permit_empty|string|max_length[100]',
        'phone' => 'permit_empty|string|max_length[9]|regex_match[/^[0-9]{9}$/]',
        'email' => 'required|max_length[100]|valid_email|is_unique[kr_administrator.email,id,{id}]',
        'password' => 'required|string|max_length[100]',
        'login_tries' => 'permit_empty|integer',
        'login_last' => 'permit_empty|valid_date[Y-m-d H:i:s]',
        'role' => 'permit_empty|in_list[ADMIN,EDITOR,VIEWER,admin,editor,viewer]',
        'avatar' => 'permit_empty|string|max_length[100]',
        'recovery_token' => 'permit_empty|string|max_length[100]',
        'recovery_request' => 'permit_empty|valid_date[Y-m-d H:i:s]',
    ];

    protected $validationMessages = [
        'id' => [
            'integer' => 'El identificador debe ser un número entero.',
        ],
        'status' => [
            'in_list' => 'El estado debe ser 0 (desactivado) o 1 (activado).',
        ],
        'name' => [
            'required'   => 'El nombre es obligatorio.',
            'string'     => 'El nombre debe ser una cadena de texto.',
            'max_length' => 'El nombre no puede superar los 100 caracteres.',
        ],
        'surname' => [
            'string'     => 'Los apellidos deben ser una cadena de texto.',
            'max_length' => 'Los apellidos no pueden superar los 100 caracteres.',
        ],
        'phone' => [
            'string'      => 'El teléfono debe ser una cadena de texto.',
            'max_length'  => 'El teléfono no puede superar los 9 caracteres.',
            'regex_match' => 'El teléfono debe tener 9 dígitos.',
        ],
        'email' => [
            'required'   => 'El email es obligatorio.',
            'max_length' => 'El email no puede superar los 100 caracteres.',
            'valid_email'=> 'El email no tiene un formato válido.',
            'is_unique'  => 'Ya existe un administrador con ese email.',
        ],
        'password' => [
            'required'   => 'La contraseña es obligatoria.',
            'string'     => 'La contraseña debe ser una cadena de texto.',
            'max_length' => 'La contraseña no puede superar los 100 caracteres.',
        ],
        'login_tries' => [
            'integer' => 'El número de intentos debe ser un entero.',
        ],
        'login_last' => [
            'valid_date' => 'La fecha del último acceso no es válida.',
        ],
        'role' => [
            'in_list' => 'El rol no es válido.',
        ],
        'avatar' => [
            'string'     => 'El avatar debe ser una cadena de texto.',
            'max_length' => 'El avatar no puede superar los 100 caracteres.',
        ],
        'recovery_token' => [
            'string'     => 'El token debe ser una cadena de texto.',
            'max_length' => 'El token no puede superar los 100 caracteres.',
        ],
        'recovery_request' => [
            'valid_date' => 'La fecha de solicitud de recuperación no es válida.',
        ],
    ];

    public static array $role = [
        'ADMIN' => 'Administrador'
    ];

    public static array $role_tag = [
        'ADMIN' => '<span class="tag is-fullwidth is-primary">Administrador</span>'
    ];
}
