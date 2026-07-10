<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table         = 'companies';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';

    protected $allowedFields = [
        'name', 'license_number', 'sk_number', 'type', 'address',
        'email', 'phone_primary', 'phone_secondary',
        'sectors', 'tagline', 'hero_title', 'hero_subtitle',
        'established', 'visi', 'misi', 'images',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'  => 'required|min_length[2]|max_length[150]',
        'email' => 'permit_empty|valid_email|max_length[150]',
    ];

    public function getSingleton(): ?array
    {
        return $this->orderBy('id', 'ASC')->first() ?: null;
    }
}