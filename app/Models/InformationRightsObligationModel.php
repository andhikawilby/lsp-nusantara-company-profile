<?php

namespace App\Models;

use CodeIgniter\Model;

class InformationRightsObligationModel extends Model
{
    protected $table         = 'information_rights_obligations';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';

    protected $allowedFields = ['type', 'item', 'is_active', 'sort_order'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public const TYPES = [
        'rights'      => 'Hak',
        'obligations' => 'Kewajiban',
    ];

    protected $validationRules = [
        'type' => 'required|in_list[rights,obligations]',
        'item' => 'required|max_length[255]',
    ];
}