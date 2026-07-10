<?php

namespace App\Models;

use CodeIgniter\Model;

class SchemeModel extends Model
{
    protected $table         = 'schemes';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'slug', 'label', 'name', 'code', 'type', 'price',
        'schedule', 'method', 'description',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function options(): array
    {
        $rows = $this->select('id, name')->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
        $opts = [];
        foreach ($rows as $r) {
            $opts[$r['id']] = $r['name'];
        }
        return $opts;
    }
}