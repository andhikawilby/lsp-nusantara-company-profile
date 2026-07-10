<?php

namespace App\Models;

use CodeIgniter\Model;

class SchemeUnitModel extends Model
{
    protected $table         = 'scheme_units';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';

    protected $allowedFields = ['scheme_id', 'code', 'name', 'sort_order'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function forScheme(int $schemeId): array
    {
        return $this->where('scheme_id', $schemeId)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }

    public function deleteForScheme(int $schemeId): void
    {
        $this->where('scheme_id', $schemeId)->delete();
    }
}
