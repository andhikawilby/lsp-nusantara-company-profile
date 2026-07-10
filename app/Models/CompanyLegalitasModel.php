<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyLegalitasModel extends Model
{
    protected $table         = 'company_legalitas';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';

    protected $allowedFields = [
        'company_id', 'title', 'label', 'value', 'issuer', 'sort_order',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'company_id' => 'required|integer',
        'title'      => 'required|max_length[150]',
        'label'      => 'required|max_length[50]',
        'value'      => 'required|max_length[100]',
    ];

    public function forCompany(int $companyId): array
    {
        return $this->where('company_id', $companyId)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }
}
