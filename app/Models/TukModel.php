<?php

namespace App\Models;

use CodeIgniter\Model;

class TukModel extends Model
{
    protected $table         = 'tuks';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'code', 'type', 'name', 'address', 'city',
        'is_active', 'sort_order',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'code'    => 'required|max_length[30]|is_unique[tuks.code,id,{id}]',
        'type'    => 'required|in_list[Mandiri,Sewaktu,Tetap]',
        'name'    => 'required|min_length[2]|max_length[200]',
        'address' => 'required',
        'city'    => 'permit_empty|max_length[100]',
    ];
}
