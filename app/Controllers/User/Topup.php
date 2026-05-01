<?php

namespace App\Controllers\User;

use App\Models\UserModel;
use App\Models\TopupModel;
use App\Models\MetodePembayaranModel;
use App\Models\ApiProviderModel;
use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class Topup extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
        $this->userModel = new UserModel();
        $this->topupModel = new TopupModel();
    }

    public function prosesPayment()
{
    if (!$this->session->has('isLogin')) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Unauthorized'
        ]);
    }

    $username = $this->session->get('username');
    $user = $this->userModel->where('username', $username)->first();

    $json = $this->request->getJSON();

    if (!$json) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid request'
        ]);
    }

    $nominal     = (int) $json->nominal;
    $metodeCode  = esc($json->metodeCode);
    $metodeName  = esc($json->metodeName);

    $existingOrder = $this->topupModel
        ->where('user_id', $user['id'])
        ->where('nominal', $nominal)
        ->where('metode', $metodeName)
        ->where('status', 'Unpaid')
        ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-10 seconds')))
        ->first();

    if ($existingOrder) {
        return $this->response->setJSON([
            'success' => true,
            'topupID' => $existingOrder['topup_id'],
            'message' => 'Pesanan sebelumnya masih diproses'
        ]);
    }

    do {
        $topupID = rand(1000000, 9999999);
        $cekID = $this->topupModel->where('topup_id', $topupID)->first();
    } while ($cekID);

    $apiProviderModel = new ApiProviderModel();
    $api = $apiProviderModel->where('kode', 'Pd')->first();

    $merchant = $api['api_id'];
    $secret   = $api['api_key'];
    $ref_id   = $topupID;

    $apiUrl = "https://api.tokopay.id";
    $url = $apiUrl . "/v1/order?merchant=$merchant&secret=$secret&ref_id=$ref_id&nominal=$nominal&metode=$metodeCode";

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CUSTOMREQUEST => 'GET',
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Payment gateway error'
        ]);
    }

    curl_close($ch);

    $responseData = json_decode($response, true);

    if (!isset($responseData['data'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => $responseData['error_msg'] ?? 'Gagal membuat pembayaran'
        ]);
    }

    $db = \Config\Database::connect();
    $db->transStart();

    $batas_pembayaran = date('Y-m-d H:i:s', strtotime('+30 minutes'));

    $data = [
        'user_id' => $user['id'],
        'username' => $user['username'],
        'topup_id' => $ref_id,
        'nominal' => $nominal,
        'fee' => $responseData['data']['total_bayar'] - $responseData['data']['total_diterima'],
        'total_pembayaran' => $responseData['data']['total_bayar'],
        'metode' => $metodeName,
        'kode_pembayaran' =>
            $responseData['data']['nomor_va']
            ?? $responseData['data']['checkout_url']
            ?? $responseData['data']['qr_link'],
        'status' => 'Unpaid',
        'batas_pembayaran' => $batas_pembayaran,
        'cara_bayar' => $responseData['data']['panduan_pembayaran'],
    ];

    $this->topupModel->insert($data);

    $db->transComplete();

    if ($db->transStatus() === false) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Database error'
        ]);
    }

    return $this->response->setJSON([
        'success' => true,
        'topupID' => $ref_id
    ]);
}

    public function downloadProdukExcel()
    {
        $produkModel = new \App\Models\ProdukModel();
        $produkList = $produkModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Kode');
        $sheet->setCellValue('C1', 'Produk');
        $sheet->setCellValue('D1', 'Item Produk');
        $sheet->setCellValue('E1', 'Harga Normal');
        $sheet->setCellValue('F1', 'Harga Basic');
        $sheet->setCellValue('G1', 'Harga Gold');
        $sheet->setCellValue('H1', 'Harga Platinum');
        $sheet->setCellValue('I1', 'Status');

        $row = 2;
        foreach ($produkList as $produk) {
            if ($produk['status'] !== 'aktif') {
                continue;
            }

            $sheet->setCellValue('A' . $row, $row - 1);
            $sheet->setCellValue('B' . $row, $produk['kode_produk']);
            $sheet->setCellValue('C' . $row, $produk['brand']);
            $sheet->setCellValue('D' . $row, $produk['nama']);
            $sheet->setCellValue('E' . $row, $produk['harga_jual']);
            $sheet->setCellValue('F' . $row, $produk['harga_basic']);
            $sheet->setCellValue('G' . $row, $produk['harga_gold']);
            $sheet->setCellValue('H' . $row, $produk['harga_platinum']);
            $sheet->setCellValue('I' . $row, 'Tersedia');

            // Format angka (E–H) ke 10.000 format Indonesia
            foreach (['E', 'F', 'G', 'H'] as $col) {
                $sheet->getStyle($col . $row)->getNumberFormat()
                    ->setFormatCode('#,##0');
            }

            // Align kiri: A–D, I
            foreach (['A', 'B', 'C', 'D', 'I'] as $col) {
                $sheet->getStyle($col . $row)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }

            // Align kanan: E–H
            foreach (['E', 'F', 'G', 'H'] as $col) {
                $sheet->getStyle($col . $row)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            }

            $row++;
        }

        $filename = 'price-list-' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
