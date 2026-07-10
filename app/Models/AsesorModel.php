<?php

namespace App\Models;

use CodeIgniter\Model;

class AsesorModel extends Model
{
    protected $table         = 'asesors';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'name', 'registration', 'address', 'is_active', 'sort_order',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'         => 'required|min_length[2]|max_length[150]',
        'registration' => 'required|max_length[50]|is_unique[asesors.registration,id,{id}]',
        'address'      => 'permit_empty|max_length[255]',
    ];
}