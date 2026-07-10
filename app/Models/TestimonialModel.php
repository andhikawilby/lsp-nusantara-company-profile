<?php

namespace App\Models;

use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table         = 'testimonials';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'name', 'role', 'content', 'image', 'rating',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'    => 'required|min_length[2]|max_length[150]',
        'role'    => 'required|max_length[200]',
        'content' => 'required',
        'rating'  => 'permit_empty|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
    ];
}
