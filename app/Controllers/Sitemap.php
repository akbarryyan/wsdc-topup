<?php

namespace App\Controllers;

use App\Models\GamesModel;
use App\Models\BeritaModel;
use App\Models\ProdukModel;

class Sitemap extends BaseController
{
    public function index()
    {
        $gamesModel  = new GamesModel();
        $beritaModel = new BeritaModel();
        $produkModel = new ProdukModel();

        $data['games']   = $gamesModel->findAll();
        $data['artikel'] = $beritaModel->findAll();
        $data['produk']  = $produkModel->findAll();

        return response()
            ->setContentType('text/xml')
            ->setBody(view('sitemap', $data));
    }
}