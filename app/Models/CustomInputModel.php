<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomInputModel extends Model
{
    protected $table = 'custom_inputs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'games_id',
        'field_1',
        'field_2',
        'field_select_title',
        'field_select'
    ];
}
