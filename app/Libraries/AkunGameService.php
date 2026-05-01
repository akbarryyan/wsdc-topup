<?php

namespace App\Libraries;

use App\Models\GamesModel;
use App\Models\KategoriAkunModel;
use App\Models\LayananAkunModel;
use App\Models\LayananAkunStockModel;
use App\Models\PembelianModel;
use App\Models\ProdukModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

class AkunGameService
{
    protected BaseConnection $db;
    protected KategoriAkunModel $kategoriAkunModel;
    protected LayananAkunModel $layananAkunModel;
    protected GamesModel $gamesModel;
    protected ProdukModel $produkModel;
    protected LayananAkunStockModel $stockModel;
    protected PembelianModel $pembelianModel;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->kategoriAkunModel = new KategoriAkunModel();
        $this->layananAkunModel = new LayananAkunModel();
        $this->gamesModel = new GamesModel();
        $this->produkModel = new ProdukModel();
        $this->stockModel = new LayananAkunStockModel();
        $this->pembelianModel = new PembelianModel();
    }

    public function ensureAkunGameCategory(): void
    {
        $existing = $this->db
            ->table('kategori')
            ->where('nama', 'Akun Game')
            ->get()
            ->getRowArray();

        if (!$existing) {
            $this->db->table('kategori')->insert(['nama' => 'Akun Game']);
        }
    }

    public function syncKategoriAkun(array $kategoriAkun, ?string $oldKode = null): void
    {
        $this->ensureAkunGameCategory();
        $gambarGame = $this->syncImageToGamesDirectory($kategoriAkun['thumbnail'] ?? null);
        $bannerGame = $this->syncImageToGamesDirectory($kategoriAkun['banner'] ?? ($kategoriAkun['thumbnail'] ?? null));

        $existing = null;
        if ($oldKode) {
            $existing = $this->gamesModel->where('slug', $oldKode)->first();
        }

        if (!$existing) {
            $existing = $this->gamesModel->where('slug', $kategoriAkun['kode'])->first();
        }

        $data = [
            'nama' => $kategoriAkun['nama'],
            'sub_nama' => $kategoriAkun['sub_nama'],
            'brand' => $kategoriAkun['nama'],
            'game_type' => null,
            'slug' => $kategoriAkun['kode'],
            'kategori' => 'Akun Game',
            'tipe' => 'Tidak',
            'tipe_target' => 'Akun',
            'gambar' => $gambarGame,
            'banner' => $bannerGame,
            'deskripsi' => $kategoriAkun['deskripsi'],
            'informasi' => $kategoriAkun['deskripsi'],
            'panduan' => 'Pilih layanan akun, lakukan pembayaran, lalu data akun akan dikirim otomatis jika stok tersedia.',
            'validasi_status' => 'NO',
            'validasi_kode' => '-',
        ];

        if ($existing) {
            $this->gamesModel->update($existing['id'], $data);
        } else {
            $this->gamesModel->insert($data);
        }

        $layananAkunList = $this->layananAkunModel
            ->where('kategori_akun_id', $kategoriAkun['id'])
            ->findAll();

        foreach ($layananAkunList as $layananAkun) {
            $this->syncLayananAkun($layananAkun);
        }
    }

    private function syncImageToGamesDirectory(?string $filename): ?string
    {
        if (empty($filename)) {
            return null;
        }

        $sourcePath = ROOTPATH . 'public/img/kategori-akun/' . $filename;
        $targetPath = ROOTPATH . 'public/img/games/' . $filename;

        if (is_file($sourcePath) && !is_file($targetPath)) {
            copy($sourcePath, $targetPath);
        }

        return $filename;
    }

    public function deleteKategoriAkun(array $kategoriAkun): void
    {
        $game = $this->gamesModel->where('slug', $kategoriAkun['kode'])->first();
        if ($game) {
            $this->gamesModel->delete($game['id']);
        }

        $layananAkunList = $this->layananAkunModel
            ->where('kategori_akun_id', $kategoriAkun['id'])
            ->findAll();

        foreach ($layananAkunList as $layananAkun) {
            $this->deleteLayananAkun($layananAkun['id']);
        }
    }

    public function syncLayananAkun(array $layananAkun): void
    {
        $kategoriAkun = $this->kategoriAkunModel->find($layananAkun['kategori_akun_id']);
        if (!$kategoriAkun) {
            return;
        }

        $this->ensureAkunGameCategory();

        $harga = (int) $layananAkun['harga'];
        $hargaMember = (int) $layananAkun['harga_member'];
        $hargaGold = (int) $layananAkun['harga_gold'];
        $hargaPlatinum = (int) $layananAkun['harga_platinum'];

        $data = [
            'layanan_akun_id' => $layananAkun['id'],
            'nama' => $layananAkun['nama_layanan'],
            'brand' => $kategoriAkun['nama'],
            'game_type' => null,
            'kategori' => 'Akun Game',
            'tipe' => 'Instant',
            'harga_provider' => 0,
            'harga_jual' => $harga,
            'harga_basic' => $hargaMember,
            'harga_gold' => $hargaGold,
            'harga_platinum' => $hargaPlatinum,
            'keuntungan' => $harga,
            'keuntungan_basic' => $hargaMember,
            'keuntungan_gold' => $hargaGold,
            'keuntungan_platinum' => $hargaPlatinum,
            'kode_produk' => 'AKN-' . $layananAkun['id'],
            'status' => $layananAkun['status'] === 'active' ? 'aktif' : 'nonaktif',
            'provider' => 'Manual',
            'logo' => '',
            'quantity' => 'Tidak',
            'quantity_number' => 0,
            'sts_flash_sale' => 'Tidak',
            'persen_diskon' => 0,
            'harga_fs' => 0,
            'harga_fs_basic' => 0,
            'harga_fs_gold' => 0,
            'harga_fs_platinum' => 0,
            'waktu_akhir_fs' => null,
            'descripsi' => $kategoriAkun['deskripsi'] ?: $layananAkun['nama_layanan'],
        ];

        $existing = $this->produkModel->where('layanan_akun_id', $layananAkun['id'])->first();

        if ($existing) {
            if ($existing['logo'] === null) {
                $data['logo'] = '';
            }
            $this->produkModel->update($existing['id'], $data);
        } else {
            $this->produkModel->insert($data);
        }
    }

    public function deleteLayananAkun(int $layananAkunId): void
    {
        $produk = $this->produkModel->where('layanan_akun_id', $layananAkunId)->first();
        if ($produk) {
            $this->produkModel->delete($produk['id']);
        }
    }

    public function fulfillPembelian(int $pembelianId): array
    {
        $pembelian = $this->pembelianModel->find($pembelianId);
        if (!$pembelian) {
            return ['status' => 'not_found'];
        }

        if (!empty($pembelian['layanan_akun_stok_id'])) {
            return ['status' => 'already_fulfilled', 'pembelian' => $pembelian];
        }

        $produk = $this->produkModel->where('kode_produk', $pembelian['kode_produk'])->first();
        if (!$produk || empty($produk['layanan_akun_id'])) {
            return ['status' => 'not_account_product', 'pembelian' => $pembelian];
        }

        $orderQuantity = $this->extractOrderQuantity($pembelian['produk'] ?? null);

        $stocks = $this->stockModel
            ->where('layanan_akun_id', $produk['layanan_akun_id'])
            ->where('status', 'available')
            ->orderBy('id', 'ASC')
            ->findAll($orderQuantity);

        if (count($stocks) < $orderQuantity) {
            $this->pembelianModel->update($pembelianId, [
                'status_pembelian' => 'Proses',
                'note' => 'Stok akun tidak mencukupi. Pesanan menunggu admin untuk pengisian ulang.',
            ]);

            return ['status' => 'out_of_stock', 'pembelian' => $this->pembelianModel->find($pembelianId)];
        }

        $noteLines = [
            'Data akun berhasil dikirim.',
            'Jumlah Order: ' . $orderQuantity,
        ];

        foreach ($stocks as $index => $stock) {
            $this->stockModel->update($stock['id'], ['status' => 'sold']);
            $noteLines[] = '';
            $noteLines[] = 'Akun ' . ($index + 1) . ':';
            $noteLines[] = 'Login: ' . $stock['credential'];
            $noteLines[] = 'Password: ' . $stock['password_akun'];
        }

        $firstStock = $stocks[0];

        $this->pembelianModel->update($pembelianId, [
            'layanan_akun_stok_id' => $firstStock['id'],
            'uid' => $firstStock['credential'],
            'server' => 'NoServer',
            'nama_target' => 'Off',
            'status_pembelian' => 'Sukses',
            'note' => implode("\n", $noteLines),
        ]);

        return [
            'status' => 'fulfilled',
            'stock' => $stocks,
            'pembelian' => $this->pembelianModel->find($pembelianId),
        ];
    }

    private function extractOrderQuantity(?string $produkName): int
    {
        if (!is_string($produkName) || $produkName === '') {
            return 1;
        }

        if (preg_match('/\((\d+)x\)\s*$/', $produkName, $matches)) {
            return max(1, (int) $matches[1]);
        }

        return 1;
    }
}
