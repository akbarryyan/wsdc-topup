<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Seo extends BaseController
{
    public function produk($slug)
    {
        $produkModel = new ProdukModel();
        $produkList = $produkModel->findAll();

        $produkData = null;

        foreach ($produkList as $p) {

            $slugBrand = url_title($p['brand'], '-', true);
            $slugNama  = url_title($p['nama'], '-', true);

            $slugProduk = 'top-up-'.$slugBrand.'-'.$slugNama;

            if ($slug == $slugProduk) {
                $produkData = $p;
                break;
            }
        }

        if (!$produkData) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'produk' => $produkData,
            'title' => 'Top Up '.$produkData['nama'].' Murah',
            'description' => 'Top up '.$produkData['nama'].' murah dan cepat.'
        ];

        return view('seo_produk', $data);
    }
}