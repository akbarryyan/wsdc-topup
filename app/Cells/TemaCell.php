<?php

namespace App\Cells;

use CodeIgniter\View\Cells\Cell;
use App\Models\TemaModel;

class TemaCell extends Cell
{
    public function temaAktif()
    {
        $temaModel = new TemaModel();
        return $temaModel->where('status', 1)->first();
    }
}
