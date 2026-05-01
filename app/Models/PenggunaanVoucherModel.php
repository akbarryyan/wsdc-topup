<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaanVoucherModel extends Model
{
    protected $table = 'penggunaan_voucher';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode', 'id_game', 'digunakan_pada'
    ];
}