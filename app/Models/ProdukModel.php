<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table      = 'produk';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama',
        'layanan_akun_id',
        'brand',
        'game_type',
        'kategori',
        'tipe',
        'harga_provider',
        'harga_jual',
        'harga_basic',
        'harga_gold',
        'harga_platinum',
        'keuntungan',
        'keuntungan_basic',
        'keuntungan_gold',
        'keuntungan_platinum',
        'kode_produk',
        'status',
        'provider',
        'logo',
        'quantity',
        'quantity_number',
        'sts_flash_sale',
        'persen_diskon',
        'harga_fs',
        'harga_fs_basic',
        'harga_fs_gold',
        'harga_fs_platinum',
        'waktu_akhir_fs',
        'descripsi'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    public function getTotalProduk()
    {
        return $this->builder()->countAllResults(false);
    }

    public function searchProduk($search, $provider, $start, $length)
    {
        $builder = $this->builder();

        if ($search) {
            $builder->groupStart()
                    ->like("brand", $search)
                    ->orLike("nama", $search)
                    ->orLike("kode_produk", $search)
                    ->groupEnd();
        }

        if ($provider) {
            $builder->like("provider", $provider);
        }

        return $builder->limit($length, $start)->get()->getResultArray();
    }

    public function countFilteredProduk($search, $provider)
    {
        $builder = $this->builder();

        if ($search) {
            $builder->groupStart()
                    ->like("brand", $search)
                    ->orLike("nama", $search)
                    ->orLike("kode_produk", $search)
                    ->groupEnd();
        }

        if ($provider) {
            $builder->like("provider", $provider);
        }

        return $builder->countAllResults();
    }

    public function getProdukByBrandAndType($brand, $gameType = null)
    {
        $builder = $this->builder();

        $builder->where('brand', $brand);

        if (!empty($gameType)) {

            $typeList = array_map('trim', explode(',', $gameType));

            $builder->whereIn('game_type', $typeList);
        }

        return $builder->get()->getResultArray();
    }
    
    public function replaceData($kataYangInginDiganti)
{
    if (empty($kataYangInginDiganti)) {
        return false;
    }

    $db = \Config\Database::connect();
    $builder = $db->table('produk');

    // Escape supaya aman
    $escaped = $db->escape($kataYangInginDiganti);

    // Hanya hapus teks yang sama persis
    $builder->set(
        'nama',
        "TRIM(REPLACE(nama, $escaped, ''))",
        false
    );

    // Supaya tidak update semua baris
    $builder->like('nama', $kataYangInginDiganti);

    $builder->update();

    return $db->affectedRows() > 0;
}

}
