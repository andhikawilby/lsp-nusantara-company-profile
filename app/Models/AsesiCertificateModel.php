<?php

namespace App\Models;

use CodeIgniter\Model;

class AsesiCertificateModel extends Model
{
    protected $table         = 'asesi_certificates';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'nama', 'no_blanko', 'no_sertifikat', 'scheme_id',
        'skema_sertifikat', 'tanggal_sertifikat', 'tanggal_berakhir',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'nama'               => 'required|min_length[2]|max_length[150]',
        'no_blanko'          => 'required|max_length[50]|is_unique[asesi_certificates.no_blanko,id,{id}]',
        'no_sertifikat'      => 'required|max_length[100]|is_unique[asesi_certificates.no_sertifikat,id,{id}]',
        'skema_sertifikat'   => 'required|max_length[200]',
        'tanggal_sertifikat' => 'required|valid_date[Y-m-d]',
        'tanggal_berakhir'   => 'required|valid_date[Y-m-d]',
    ];
}
