<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingArticlesModel extends Model
{
    protected $table      = 'pengaturan_articles';
    protected $primaryKey = 'id';

    protected $allowedFields = ['username', 'phone', 'email', 'gambar'];
    protected $useTimestamps = false;

    public function getUser($username)
    {
        return $this->where('username', $username)->first();
    }

    public function saveUser($data)
    {
        return $this->save($data);
    }
}
