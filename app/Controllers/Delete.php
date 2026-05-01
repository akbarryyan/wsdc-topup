<?php

namespace App\Controllers;

use App\Models\DeleteModel;
use CodeIgniter\HTTP\Response;

class Delete extends BaseController
{
    public function deleteAllProducts()
    {
        $token = $this->request->getGet('token');
        $validToken = getenv('app.token');

        if ($token !== $validToken) {
            return redirect()->to('/')->with('error', 'Token tidak valid!');
        }

        $DeleteModel = new DeleteModel();

        if ($DeleteModel->truncate()) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Semua produk sukses di hapus dari Database.']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal delete produk dari Database.']);
        }
    }
}
