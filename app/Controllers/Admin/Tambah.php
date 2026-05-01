<?php

namespace App\Controllers\Admin;

use App\Libraries\AkunGameService;
use App\Models\UserModel;
use App\Models\BannerModel;
use App\Models\GamesModel;
use App\Models\LayananModel;
use App\Models\KategoriModel;
use App\Models\KategoriAkunModel;
use App\Models\LayananAkunModel;
use App\Models\LayananAkunStockModel;
use App\Models\ProdukModel;
use App\Models\BeritaModel;
use App\Models\MetodePembayaranModel;
use App\Models\VoucherModel;
use App\Models\CustomInputModel;
use App\Models\ReviewModel;
use App\Controllers\BaseController;

class Tambah extends BaseController
{
  public function __construct()
  {
    $this->session = session();
  }

  public function tambahBanner()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $bannerModel = new BannerModel();
      $gambar = $this->request->getFile("gambar");

      $data = [
        "judul" => $this->request->getPost("judul"),
        "tipe" => $this->request->getPost("tipe"),
        "pesan" => $this->request->getPost("pesan"),
      ];

      if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
        $gambar->move(FCPATH . "img/banner/");
        $data["gambar"] = $gambar->getName();
      } else {
        $data["gambar"] = null;
      }

      $bannerModel->insert($data);

      session()->setFlashdata("success", "Banner berhasil ditambahkan.");
      return redirect()->to("id-id/admin/dashboard/banner");
    }
  }

  public function tambahMetode()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $model = new MetodePembayaranModel();
      $gambar = $this->request->getFile("gambar");

      if ($gambar->isValid() && !$gambar->hasMoved()) {
        $gambar->move(FCPATH . "img/metode/");
        $data = [
          "gambar" => $gambar->getName(),
          "nama" => $this->request->getPost("nama"),
          "keterangan" => $this->request->getPost("keterangan"),
          "kode" => $this->request->getPost("kode"),
          "kategori" => $this->request->getPost("kategori"),
          "provider" => $this->request->getPost("provider"),
          "web_manage" => $this->request->getPost("web_manage"),
        ];

        $model->insert($data);

        session()->setFlashdata(
          "success",
          "Metode pembayaran berhasil ditambahkan."
        );
      } else {
        session()->setFlashdata("error", "Gagal mengunggah gambar.");
      }

      return redirect()->to("id-id/admin/dashboard/metode-pembayaran");
    }
  }

  public function tambahKategori()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $kategoriModel = new KategoriModel();

      $data = [
        "nama" => $this->request->getPost("nama"),
      ];

      $kategoriModel->insert($data);

      session()->setFlashdata("success", "Kategori berhasil ditambahkan.");

      return redirect()->to("id-id/admin/dashboard/kategori");
    }
  }

  public function tambahKategoriAkun()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $kategoriAkunModel = new KategoriAkunModel();

      $kode = trim((string) $this->request->getPost("kode"));
      $existingKategoriAkun = $kategoriAkunModel->where("kode", $kode)->first();

      if ($existingKategoriAkun) {
        session()->setFlashdata("error", "Kode kategori akun sudah digunakan.");
        return redirect()->back()->withInput();
      }

      $thumbnail = $this->request->getFile("thumbnail");
      $banner = $this->request->getFile("banner");

      if (!$thumbnail->isValid() || !$banner->isValid()) {
        session()->setFlashdata("error", "Thumbnail atau banner tidak valid.");
        return redirect()->back()->withInput();
      }

      $thumbnailName = time() . "-" . $thumbnail->getRandomName();
      $bannerName = time() . "-" . $banner->getRandomName();

      $thumbnail->move(FCPATH . "img/kategori-akun/", $thumbnailName);
      $banner->move(FCPATH . "img/kategori-akun/", $bannerName);

      $data = [
        "nama" => $this->request->getPost("nama"),
        "sub_nama" => $this->request->getPost("sub_nama"),
        "kode" => $kode,
        "deskripsi" => $this->request->getPost("deskripsi"),
        "thumbnail" => $thumbnailName,
        "banner" => $bannerName,
        "status" => $this->request->getPost("status"),
        "created_at" => date("Y-m-d H:i:s"),
      ];

      $kategoriAkunModel->insert($data);
      $kategoriAkunId = $kategoriAkunModel->getInsertID();
      $createdKategoriAkun = $kategoriAkunModel->find($kategoriAkunId);

      if ($createdKategoriAkun) {
        (new AkunGameService())->syncKategoriAkun($createdKategoriAkun);
      }

      session()->setFlashdata("success", "Kategori akun berhasil ditambahkan.");

      return redirect()->to("id-id/admin/dashboard/kategori-akun");
    }
  }

  public function tambahLayananAkun()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $layananAkunModel = new LayananAkunModel();

      $data = [
        "kategori_akun_id" => $this->request->getPost("kategori_akun_id"),
        "nama_layanan" => $this->request->getPost("nama_layanan"),
        "harga" => $this->request->getPost("harga"),
        "harga_member" => $this->request->getPost("harga_member"),
        "harga_platinum" => $this->request->getPost("harga_platinum"),
        "harga_gold" => $this->request->getPost("harga_gold"),
        "status" => $this->request->getPost("status"),
        "created_at" => date("Y-m-d H:i:s"),
      ];

      $layananAkunModel->insert($data);
      $layananAkunId = $layananAkunModel->getInsertID();
      $createdLayananAkun = $layananAkunModel->find($layananAkunId);

      if ($createdLayananAkun) {
        (new AkunGameService())->syncLayananAkun($createdLayananAkun);
      }

      session()->setFlashdata("success", "Layanan akun berhasil ditambahkan.");

      return redirect()->to("id-id/admin/dashboard/layanan-akun");
    }
  }

  public function tambahStokLayananAkun($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $layananAkunModel = new LayananAkunModel();
    $layananAkun = $layananAkunModel->find($id);

    if (!$layananAkun) {
      session()->setFlashdata("error", "Layanan akun tidak ditemukan.");
      return redirect()->to("id-id/admin/dashboard/layanan-akun");
    }

    $rawDataAkun = trim((string) $this->request->getPost("data_akun"));
    if ($rawDataAkun === "") {
      session()->setFlashdata("error", "Data akun wajib diisi.");
      return redirect()->back()->withInput();
    }

    $barisAkun = preg_split('/\r\n|\r|\n/', $rawDataAkun);
    $dataInsert = [];
    $barisTidakValid = [];

    foreach ($barisAkun as $nomorBaris => $baris) {
      $baris = trim($baris);

      if ($baris === "") {
        continue;
      }

      $parts = explode(':', $baris, 2);
      if (count($parts) !== 2) {
        $barisTidakValid[] = $nomorBaris + 1;
        continue;
      }

      $credential = trim($parts[0]);
      $passwordAkun = trim($parts[1]);

      if ($credential === "" || $passwordAkun === "") {
        $barisTidakValid[] = $nomorBaris + 1;
        continue;
      }

      $dataInsert[] = [
        "layanan_akun_id" => $id,
        "credential" => $credential,
        "password_akun" => $passwordAkun,
        "status" => "available",
        "created_at" => date("Y-m-d H:i:s"),
      ];
    }

    if (empty($dataInsert)) {
      session()->setFlashdata("error", "Tidak ada data akun valid untuk disimpan.");
      return redirect()->back()->withInput();
    }

    $layananAkunStockModel = new LayananAkunStockModel();
    $layananAkunStockModel->insertBatch($dataInsert);

    $pesan = count($dataInsert) . " akun berhasil ditambahkan.";
    if (!empty($barisTidakValid)) {
      $pesan .= " Baris tidak valid: " . implode(", ", $barisTidakValid) . ".";
    }

    session()->setFlashdata("success", $pesan);
    return redirect()->to("id-id/admin/dashboard/layanan-akun/kelola-akun/" . $id);
  }

  public function tambahLayanan()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $layananModel = new LayananModel();

      $data = [
        "nama" => $this->request->getPost("nama"),
      ];

      $layananModel->insert($data);

      session()->setFlashdata("success", "Layanan berhasil ditambahkan.");

      return redirect()->to("id-id/admin/dashboard/layanan");
    }
  }
  
  public function tambahGames()
    {
        if (!$this->session->has("isLogin")) {
            return redirect()->to("id-id/sign-in");
        }
    
        if ($this->session->get("role") != "admin") {
            return redirect()->to("/");
        }
    
        if ($this->request->getMethod() === "post") {
    
            $gamesModel = new GamesModel();
            $customInputModel = new CustomInputModel();
    
            $gambar = $this->request->getFile("gambar");
            $banner = $this->request->getFile("banner");
    
            if (!$gambar->isValid() || !$banner->isValid()) {
                session()->setFlashdata("error", "Gambar atau banner tidak valid.");
                return redirect()->back();
            }
    
            $randomGambar = time() . "-" . $gambar->getRandomName();
            $randomBanner = time() . "-" . $banner->getRandomName();
    
            $gambar->move(FCPATH . "img/games/", $randomGambar);
            $banner->move(FCPATH . "img/games/", $randomBanner);
    
            $dataGame = [
                "gambar" => $randomGambar,
                "banner" => $randomBanner,
                "nama" => $this->request->getPost("nama"),
                "sub_nama" => $this->request->getPost("sub_nama"),
                "brand" => $this->request->getPost("brand"),
                "game_type" => $this->request->getPost("game_type"),
                "slug" => $this->createSlug($this->request->getPost("nama")),
                "kategori" => $this->request->getPost("kategori"),
                "tipe" => $this->request->getPost("tipe"),
                "tipe_target" => $this->request->getPost("tipe_target"),
                "informasi" => $this->request->getPost("informasi"),
                "panduan" => $this->request->getPost("panduan"),
                "validasi_status" => $this->request->getPost("validasi_status"),
                "validasi_kode" => $this->request->getPost("validasi_kode"),
            ];
    
            $gamesModel->insert($dataGame);
            $games_id = $gamesModel->insertID();
    
            $field1 = implode(",", [
                $this->request->getPost("inputs_1_title"),
                $this->request->getPost("inputs_1_name"),
                $this->request->getPost("inputs_1_type")
            ]);
    
            $field2 = null;
            if ($this->request->getPost("inputs_2_title")) {
                $field2 = implode(",", [
                    $this->request->getPost("inputs_2_title"),
                    $this->request->getPost("inputs_2_name"),
                    $this->request->getPost("inputs_2_type")
                ]);
            }
    
            $customInputModel->insert([
                "games_id" => $games_id,
                "field_1" => $field1,
                "field_2" => $field2,
                "field_select_title" => $this->request->getPost("inputs_2_label"),
                "field_select" => $this->request->getPost("inputs_2_value"),
            ]);
    
            session()->setFlashdata("success", "Games berhasil ditambahkan.");
            return redirect()->to("id-id/admin/dashboard/games");
        }
    }

  private function createSlug($nama)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $slug = url_title($nama, "-", true);
    $gamesModel = new GamesModel();

    $suffix = "";
    $counter = 1;

    while ($gamesModel->where("slug", $slug . $suffix)->first() !== null) {
      $suffix = "-" . $counter;
      $counter++;
    }

    return $slug . $suffix;
  }

  public function tambahProduk()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $produkModel = new ProdukModel();

      $logo = $this->request->getFile("logo");
      $kodeProduk = $this->request->getPost("kode_produk");

      $existingProduk = $produkModel
        ->where("kode_produk", $kodeProduk)
        ->first();

      if ($existingProduk) {
        session()->setFlashdata(
          "error",
          "Kode produk sudah ada, silakan gunakan kode yang lain."
        );
        return redirect()->to("id-id/admin/dashboard/produk");
      }

      if ($logo->isValid() && !$logo->hasMoved()) {
        $logoName = $logo->getRandomName();
        $logo->move(FCPATH . "img/produk/", $logoName);

        $data = [
          "logo" => $logo->getName(),
          "nama" => $this->request->getPost("nama"),
          "brand" => $this->request->getPost("brand"),
          "game_type" => $this->request->getPost("game_type"),
          "tipe" => $this->request->getPost("tipe"),
          "harga_provider" => $this->request->getPost("harga_provider"),
          "harga_jual" => $this->request->getPost("harga_jual"),
          "harga_basic" => $this->request->getPost("harga_basic"),
          "harga_gold" => $this->request->getPost("harga_gold"),
          "harga_platinum" => $this->request->getPost("harga_platinum"),
          "keuntungan" => $this->request->getPost("keuntungan"),
          "keuntungan_basic" => $this->request->getPost("keuntungan_basic"),
          "keuntungan_gold" => $this->request->getPost("keuntungan_gold"),
          "keuntungan_platinum" => $this->request->getPost(
            "keuntungan_platinum"
          ),
          "kode_produk" => $kodeProduk,
          "status" => $this->request->getPost("status"),
          "provider" => $this->request->getPost("provider"),
          "quantity" => $this->request->getPost("quantity"),
          "quantity_number" => $this->request->getPost("quantity_number"),
          "sts_flash_sale" => $this->request->getPost("sts_flash_sale"),
          "persen_diskon" => $this->request->getPost("persen_diskon"),
          "harga_fs" => $this->request->getPost("harga_fs"),
          "harga_fs_basic" => $this->request->getPost("harga_fs_basic"),
          "harga_fs_gold" => $this->request->getPost("harga_fs_gold"),
          "harga_fs_platinum" => $this->request->getPost("harga_fs_platinum"),
          "waktu_akhir_fs" => $this->request->getPost("waktu_akhir_fs"),
        ];

        $produkModel->insert($data);
        session()->setFlashdata("success", "Produk berhasil ditambahkan.");
      } else {
        session()->setFlashdata("error", "Gagal mengunggah logo.");
      }

      return redirect()->to("id-id/admin/dashboard/produk");
    }
  }

  public function tambahBerita()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $beritaModel = new BeritaModel();
      $gambar = $this->request->getFile("gambar");
      $judul = $this->request->getPost("judul");
      $games = $this->request->getPost("games");
      $slug = $this->createSlug($judul);

      if ($gambar->isValid() && !$gambar->hasMoved()) {
        $randomName = time() . "-" . $gambar->getRandomName();
        $gambar->move(FCPATH . "img/berita/", $randomName);

        $data = [
          "gambar" => $randomName,
          "judul" => $this->request->getPost("judul"),
          "deskripsi" => $this->request->getPost("deskripsi"),
          "slug" => $slug,
          "games" => $games,
        ];

        $beritaModel->insert($data);

        session()->setFlashdata("success", "Berita berhasil ditambahkan.");
      } else {
        session()->setFlashdata("error", "Gagal mengunggah gambar.");
      }

      return redirect()->to("id-id/admin/dashboard/berita");
    }
  }

  public function tambahTestimoni()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $reviewModel = new ReviewModel();

      $username = trim((string) $this->request->getPost("username"));
      $whatsapp = trim((string) $this->request->getPost("whatsapp"));

      if ($username === "" && $whatsapp === "") {
        session()->setFlashdata("error", "Username atau WhatsApp wajib diisi.");
        return redirect()->back()->withInput();
      }

      $data = [
        "order_id" => trim((string) $this->request->getPost("order_id")) ?: null,
        "username" => $username ?: null,
        "whatsapp" => $whatsapp ?: null,
        "game" => trim((string) $this->request->getPost("game")),
        "produk" => trim((string) $this->request->getPost("produk")),
        "rating" => (int) $this->request->getPost("rating"),
        "note" => trim((string) $this->request->getPost("note")),
        "status" => strtolower((string) $this->request->getPost("status")) === "ya" ? "ya" : "tidak",
      ];

      $reviewModel->insert($data);
      session()->setFlashdata("success", "Testimoni berhasil ditambahkan.");

      return redirect()->to("id-id/admin/dashboard/testimoni");
    }
  }

  private function createSlugBerita($judul)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $slug = url_title($judul, "-", true);
    $beritaModel = new BeritaModel();

    $suffix = "";
    $counter = 1;

    while ($beritaModel->where("slug", $slug . $suffix)->first() !== null) {
      $suffix = "-" . $counter;
      $counter++;
    }

    return $slug . $suffix;
  }
  
  public function replace()
{
    $kataYangInginDiganti = $this->request->getPost('kata_yang_ingin_diganti');
    try {
        $model = new ProdukModel();
        $result = $model->replaceData($kataYangInginDiganti);
        if ($result) {
            session()->setFlashdata('success', 'Data berhasil diganti.');
        } else {
            session()->setFlashdata('error', 'Gagal mengganti data.');
        }
    } catch (\Exception $e) {
        session()->setFlashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
    return redirect()->to('id-id/admin/dashboard/produk');
}

  public function tambahVoucher()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }

    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    if ($this->request->getMethod() === "post") {
      $voucherModel = new VoucherModel();

      $voucherKode = $this->request->getPost("kode");

      $existingVoucher = $voucherModel->where("kode", $voucherKode)->first();

      if ($existingVoucher) {
        session()->setFlashdata(
          "error",
          "Kode promo sudah ada, silakan gunakan kode yang lain."
        );
        return redirect()->to("id-id/admin/dashboard/voucher");
      }

      $data = [
        "kode" => $voucherKode,
        "persen_diskon" => $this->request->getPost("persen_diskon"),
        "min_pembelian" => $this->request->getPost("min_pembelian"),
        "max_pembelian" => $this->request->getPost("max_pembelian"),
        "min_per_id" => $this->request->getPost("min_per_id"),
        "brand_tersedia" => $this->request->getPost("brand_tersedia"),
        "stok" => $this->request->getPost("stok"),
        "purchase" => "0",
        "status" => $this->request->getPost("status"),
        "kadaluarsa" => $this->request->getPost("kadaluarsa"),
      ];

      $voucherModel->insert($data);
      session()->setFlashdata("success", "Voucher berhasil ditambahkan.");

      return redirect()->to("id-id/admin/dashboard/voucher");
    }
  }
}
