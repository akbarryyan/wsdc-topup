<?php

namespace App\Models;

use CodeIgniter\Model;

class TemaModel extends Model
{
    protected $table = 'tema';
    protected $primaryKey = 'id';
    protected $allowedFields = ['tema', 'style', 'class', 'status', 'created_at', 'updated_at'];
}
