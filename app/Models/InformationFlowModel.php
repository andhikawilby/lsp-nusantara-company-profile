<?php

namespace App\Models;

use CodeIgniter\Model;

class InformationFlowModel extends Model
{
    protected $table         = 'information_flows';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';

    protected $allowedFields = ['step', 'title', 'description', 'icon', 'is_active'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'step'        => 'required|integer|greater_than[0]|is_unique[information_flows.step,id,{id}]',
        'title'       => 'required|max_length[150]',
        'description' => 'required',
    ];
}