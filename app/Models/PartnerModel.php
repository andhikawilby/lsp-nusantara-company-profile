<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnerModel extends Model
{
    protected $table         = 'partners';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'name', 'subtitle', 'logo', 'category', 'website',
        'is_active', 'sort_order',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public const CATEGORIES = [
        'pemerintah'   => 'Instansi Pemerintah & Lembaga',
        'bumn'         => 'BUMN Sektor Energi',
        'kementerian'  => 'Kementerian / Regulator',
        'swasta'       => 'Perusahaan Swasta / Industri',
        'asosiasi'     => 'Asosiasi & Profesi',
        'pendidikan'   => 'Universitas & Lembaga Pendidikan',
        'tuk_internal' => 'Mitra TUK Internal',
    ];

    protected $validationRules = [
        'name'     => 'required|min_length[2]|max_length[150]',
        'category' => 'permit_empty|in_list[pemerintah,bumn,kementerian,swasta,asosiasi,pendidikan,tuk_internal]',
    ];
}
