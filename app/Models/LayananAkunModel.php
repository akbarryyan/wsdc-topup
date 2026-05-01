<?php

namespace App\Models;

use CodeIgniter\Model;

class LayananAkunModel extends Model
{
    protected $table = 'layanan_akun';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kategori_akun_id',
        'nama_layanan',
        'harga',
        'harga_member',
        'harga_platinum',
        'harga_gold',
        'status',
        'created_at',
    ];

    protected $useTimestamps = false;
    protected $useSoftDeletes = false;
    protected $returnType = 'array';
}
