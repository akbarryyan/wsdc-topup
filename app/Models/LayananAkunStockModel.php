<?php

namespace App\Models;

use CodeIgniter\Model;

class LayananAkunStockModel extends Model
{
    protected $table = 'layanan_akun_stok';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'layanan_akun_id',
        'credential',
        'password_akun',
        'status',
        'created_at',
    ];

    protected $useTimestamps = false;
    protected $useSoftDeletes = false;
    protected $returnType = 'array';
}
