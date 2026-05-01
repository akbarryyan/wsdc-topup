<?php

namespace App\Models;

use CodeIgniter\Model;

class VoucherModel extends Model
{
    protected $table = 'voucher_diskon';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode', 'persen_diskon', 'min_pembelian', 'max_pembelian', 'min_per_id', 'brand_tersedia', 'stok', 'purchase', 'status', 'kadaluarsa'
    ];
}