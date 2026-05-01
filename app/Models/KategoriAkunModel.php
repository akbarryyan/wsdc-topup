<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriAkunModel extends Model
{
    protected $table = 'kategori_akun';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama',
        'sub_nama',
        'kode',
        'deskripsi',
        'thumbnail',
        'banner',
        'status',
        'created_at',
    ];

    protected $useTimestamps = false;
    protected $useSoftDeletes = false;
    protected $returnType = 'array';
}
