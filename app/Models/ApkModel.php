<?php

namespace App\Models;

use CodeIgniter\Model;

class ApkModel extends Model
{
  protected $table = "apks";
  protected $primaryKey = "id";
  protected $allowedFields = [
    "name",
    "filename",
    "status",
    "version",
    "uploaded_at",
  ];
  protected $useTimestamps = false;
}
