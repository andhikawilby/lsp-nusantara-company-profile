<?php

namespace App\Models;

use CodeIgniter\Model;

class InformationRequirementModel extends Model
{
    protected $table         = 'information_requirements';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';

    protected $allowedFields = ['category', 'item', 'is_active', 'sort_order'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public const CATEGORIES = ['Dokumen Utama', 'Dokumen Pendukung'];

    protected $validationRules = [
        'category' => 'required|in_list[Dokumen Utama,Dokumen Pendukung]',
        'item'     => 'required|max_length[255]',
    ];
}