<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table         = 'news';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'slug', 'title', 'category', 'date_iso', 'date_label',
        'author', 'reading', 'excerpt', 'image', 'body',
        'meta_title', 'meta_description', 'is_published', 'view_count',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'slug'     => 'required|alpha_dash|max_length[200]|is_unique[news.slug,id,{id}]',
        'title'    => 'required|min_length[3]|max_length[255]',
        'category' => 'required|max_length[50]',
        'date_iso' => 'required|valid_date[Y-m-d]',
        'excerpt'  => 'required|max_length[500]',
        'body'     => 'required',
    ];

    protected $validationMessages = [
        'slug' => [
            'is_unique' => 'Slug sudah dipakai artikel lain.',
            'alpha_dash' => 'Slug hanya boleh berisi huruf, angka, strip (-) dan underscore (_).',
        ],
    ];
}