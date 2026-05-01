<?php

namespace App\Models;

use CodeIgniter\Model;

class LayananModel extends Model
{
    protected $table      = 'layanan';
    protected $primaryKey = 'id';

    protected $allowedFields = ['nama'];

    protected $useTimestamps = false;
    protected $useSoftDeletes = false;

    protected $returnType     = 'array';
    
    public function getTotalLayanan()
    {
        $result = $this->selectCount('id')->get()->getRowArray();
    
        return !empty($result) ? $result['id'] : 0;
    }
}