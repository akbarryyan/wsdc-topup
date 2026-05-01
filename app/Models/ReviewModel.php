<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table = 'review';
    protected $primaryKey = 'id';
    protected $allowedFields = ['order_id', 'username', 'whatsapp', 'game', 'produk', 'rating', 'note', 'status'];
    protected $useTimestamps = true;
}
