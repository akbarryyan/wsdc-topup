<?php

namespace App\Models;

use CodeIgniter\Model;

class DeleteModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'brand', 'provider'];
}
