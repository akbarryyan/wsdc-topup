<?php

namespace App\Controllers\Admin;

use App\Libraries\AkunGameService;
use App\Models\UserModel;
use App\Models\PembelianModel;
use App\Models\JokiModel;
use App\Models\ProdukModel;
use App\Models\WebsiteModel;
use App\Models\TemaModel;
use App\Models\GamesModel;
use App\Models\TopupModel;
use App\Models\ApiProviderModel;
use App\Models\BeritaModel;
use App\Models\SettingArticlesModel;
use App\Models\MetodePembayaranModel;
use App\Models\ApkModel;
use App\Models\CustomInputModel;
use App\Models\KategoriAkunModel;
use App\Models\LayananAkunModel;
use App\Models\ReviewModel;
use App\Controllers\BaseController;

class Update extends BaseController
{
  private $envPath;
  
  public function __construct()
  {
    $this->session = session();
    $this->websiteModel = new WebsiteModel();
    $this->temaModel = new TemaModel();
    $this->envPath = ROOTPATH . '.env';
  }

  public function updateWebsite()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $validationRules = [
      "web_title" => "required",
      "web_author" => "required",
      "web_keywords" => "required",
      "web_description" => "required",
      "akun_game_info_link" => "permit_empty|valid_url_strict",
      "web_icon" => "max_size[web_icon,10240]|ext_in[web_icon,png,webp]",
      "web_logo" =>
        "max_size[web_logo,10240]|ext_in[web_logo,png,jpg,jpeg,gif,webp]",
      "web_footer" =>
        "max_size[web_footer,10240]|ext_in[web_footer,png,jpg,jpeg,gif,webp]",
    ];

    if (!$this->validate($validationRules)) {
      return redirect()
        ->to(base_url("id-id/admin/dashboard/website"))
        ->withInput()
        ->with("errors", $this->validator->getErrors());
    }

    $settings = $this->websiteModel->first();
    $updateData = [];

    $webIcon = $this->request->getFile("web_icon");
    if ($webIcon && $webIcon->isValid() && !$webIcon->hasMoved()) {
      $namaIcon = $webIcon->getName();
      $pathIconBaru = FCPATH . "img/web/" . $namaIcon;

      if (!file_exists($pathIconBaru)) {
        if (
          !empty($settings["web_icon"]) &&
          $settings["web_icon"] !== $namaIcon
        ) {
          $pathIconLama = FCPATH . "img/web/" . $settings["web_icon"];
          if (file_exists($pathIconLama)) {
            unlink($pathIconLama);
          }
        }

        $webIcon->move(FCPATH . "img/web/", $namaIcon);
      }

      $updateData["web_icon"] = $namaIcon;
    }

    $webLogo = $this->request->getFile("web_logo");
    if ($webLogo && $webLogo->isValid() && !$webLogo->hasMoved()) {
      $namaLogo = $webLogo->getName();
      $pathLogoBaru = FCPATH . "img/web/" . $namaLogo;

      if (!file_exists($pathLogoBaru)) {
        if (
          !empty($settings["web_logo"]) &&
          $settings["web_logo"] !== $namaLogo
        ) {
          $pathLogoLama = FCPATH . "img/web/" . $settings["web_logo"];
          if (file_exists($pathLogoLama)) {
            unlink($pathLogoLama);
          }
        }

        $webLogo->move(FCPATH . "img/web/", $namaLogo);
      }

      $updateData["web_logo"] = $namaLogo;
    }

    $webFooter = $this->request->getFile("web_footer");
    if ($webFooter && $webFooter->isValid() && !$webFooter->hasMoved()) {
      $namaFooter = $webFooter->getName();
      $pathFooterBaru = FCPATH . "img/web/" . $namaFooter;

      if (!file_exists($pathFooterBaru)) {
        if (
          !empty($settings["web_footer"]) &&
          $settings["web_footer"] !== $namaFooter
        ) {
          $pathFooterLama =
            FCPATH . "img/web/" . $settings["web_footer"];
          if (file_exists($pathFooterLama)) {
            unlink($pathFooterLama);
          }
        }

        $webFooter->move(FCPATH . "img/web/", $namaFooter);
      }

      $updateData["web_footer"] = $namaFooter;
    }

    $updateData = array_merge($updateData, [
      "web_title" => $this->request->getPost("web_title"),
      "web_author" => $this->request->getPost("web_author"),
      "web_keywords" => $this->request->getPost("web_keywords"),
      "web_description" => $this->request->getPost("web_description"),
      "whatsapp_admin" => $this->request->getPost("whatsapp_admin"),
      "whatsapp_cs" => $this->request->getPost("whatsapp_cs"),
      "instagram" => $this->request->getPost("instagram"),
      "tiktok" => $this->request->getPost("tiktok"),
      "telegram" => $this->request->getPost("telegram"),
      "email" => $this->request->getPost("email"),
      "alamat_jalan" => $this->request->getPost("alamat_jalan"),
      "invoice" => $this->request->getPost("invoice"),
      "akun_game_info_link" => $this->request->getPost("akun_game_info_link"),
    ]);

    $this->websiteModel->update($settings["id"], $updateData);

    session()->setFlashdata("success", "Data berhasil diperbarui");
    return redirect()->to(base_url("id-id/admin/dashboard/website"));
  }
  
public function updateSmtp()
{
    $data = $this->request->getPost();
    $env = file_get_contents($this->envPath);

    foreach ($data as $key => $value) {

        // paksa semua pakai format titik
        $dotKey = str_replace('_', '.', $key);

        // regex: cocokkan versi titik ATAU underscore
        $pattern = "/^(" . preg_quote($dotKey, '/') . "|" . preg_quote(str_replace('.', '_', $dotKey), '/') . ")\s*=\s*.*/m";

        $replacement = "{$dotKey} = \"{$value}\"";

        if (preg_match($pattern, $env)) {
            // update variabel yang ada (format apapun)
            $env = preg_replace($pattern, $replacement, $env);
        } else {
            // jika tidak ada, tambahkan
            $env .= PHP_EOL . $replacement;
        }
    }

    file_put_contents($this->envPath, $env);

    return redirect()->back()->with('success', 'Konfigurasi SMTP berhasil diperbarui!');
}


  public function updateTema($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/admin/dashboard");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $temaModel = new TemaModel();

    $temaModel
      ->where("status", 1)
      ->set(["status" => 0])
      ->update();

    $customCss = $this->request->getPost("custom_css");

    $data = ["status" => 1];

    if (!empty($customCss)) {
      $data["style"] = $customCss;
    }

    // update tema terpilih
    $temaModel->update($id, $data);

    session()->setFlashdata("success", "Tema berhasil diperbarui");

    return redirect()->to(base_url("id-id/admin/dashboard/tema"));
  }

  public function updateProduk($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }

    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $produkModel = new ProdukModel();
    $produk = $produkModel->find($id);

    if (!$produk) {
      session()->setFlashdata("error", "Produk tidak ditemukan");
      return redirect()->to(base_url("id-id/admin/dashboard/produk/"));
    }

    $logo = $this->request->getFile("logo");
    $logoBaru = $produk["logo"];

    if ($logo && $logo->isValid() && !$logo->hasMoved()) {
      $namaFile = $logo->getName();
      $targetPath = FCPATH . "img/produk/" . $namaFile;

      if (!file_exists($targetPath)) {
        if ($produk["logo"] !== $namaFile) {
          $pathLama = FCPATH . "img/produk/" . $produk["logo"];
          if (file_exists($pathLama) && is_file($pathLama)) {
            unlink($pathLama);
          }
        }

        $logo->move(FCPATH . "img/produk/", $namaFile);
      }

      $logoBaru = $namaFile;
    }

    $quantity = $this->request->getPost("quantity") === "Ya" ? "Ya" : "Tidak";
    $sts_flash_sale =
      $this->request->getPost("sts_flash_sale") === "Ya" ? "Ya" : "Tidak";

    $dataUpdate = [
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
      "keuntungan_platinum" => $this->request->getPost("keuntungan_platinum"),
      "kode_produk" => $this->request->getPost("kode_produk"),
      "status" => $this->request->getPost("status"),
      "provider" => $this->request->getPost("provider"),
      "quantity" => $quantity,
      "quantity_number" => $this->request->getPost("quantity_number"),
      "sts_flash_sale" => $sts_flash_sale,
      "persen_diskon" => $this->request->getPost("persen_diskon"),
      "harga_fs" => $this->request->getPost("harga_fs"),
      "harga_fs_basic" => $this->request->getPost("harga_fs_basic"),
      "harga_fs_gold" => $this->request->getPost("harga_fs_gold"),
      "harga_fs_platinum" => $this->request->getPost("harga_fs_platinum"),
      "waktu_akhir_fs" => $this->request->getPost("waktu_akhir_fs"),
      "logo" => $logoBaru,
    ];

    $produkModel->update($id, $dataUpdate);
    session()->setFlashdata("success", "Produk berhasil diupdate");

    return redirect()->to(base_url("id-id/admin/dashboard/produk/"));
  }

  public function updateKategoriAkun($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $kategoriAkunModel = new KategoriAkunModel();
    $kategoriAkun = $kategoriAkunModel->find($id);
    $oldKode = $kategoriAkun['kode'] ?? null;

    if (!$kategoriAkun) {
      session()->setFlashdata("error", "Kategori akun tidak ditemukan.");
      return redirect()->to("id-id/admin/dashboard/kategori-akun");
    }

    $kode = trim((string) $this->request->getPost("kode"));
    $existingKode = $kategoriAkunModel
      ->where("kode", $kode)
      ->where("id !=", $id)
      ->first();

    if ($existingKode) {
      session()->setFlashdata("error", "Kode kategori akun sudah digunakan.");
      return redirect()->back()->withInput();
    }

    $thumbnailBaru = $kategoriAkun["thumbnail"];
    $bannerBaru = $kategoriAkun["banner"];

    $thumbnail = $this->request->getFile("thumbnail");
    if ($thumbnail && $thumbnail->isValid() && !$thumbnail->hasMoved()) {
      $thumbnailName = time() . "-" . $thumbnail->getRandomName();
      $thumbnail->move(FCPATH . "img/kategori-akun/", $thumbnailName);

      if (!empty($kategoriAkun["thumbnail"])) {
        $thumbnailLama = FCPATH . "img/kategori-akun/" . $kategoriAkun["thumbnail"];
        if (file_exists($thumbnailLama) && is_file($thumbnailLama)) {
          unlink($thumbnailLama);
        }
      }

      $thumbnailBaru = $thumbnailName;
    }

    $banner = $this->request->getFile("banner");
    if ($banner && $banner->isValid() && !$banner->hasMoved()) {
      $bannerName = time() . "-" . $banner->getRandomName();
      $banner->move(FCPATH . "img/kategori-akun/", $bannerName);

      if (!empty($kategoriAkun["banner"])) {
        $bannerLama = FCPATH . "img/kategori-akun/" . $kategoriAkun["banner"];
        if (file_exists($bannerLama) && is_file($bannerLama)) {
          unlink($bannerLama);
        }
      }

      $bannerBaru = $bannerName;
    }

    $kategoriAkunModel->update($id, [
      "nama" => $this->request->getPost("nama"),
      "sub_nama" => $this->request->getPost("sub_nama"),
      "kode" => $kode,
      "deskripsi" => $this->request->getPost("deskripsi"),
      "thumbnail" => $thumbnailBaru,
      "banner" => $bannerBaru,
      "status" => $this->request->getPost("status"),
    ]);

    $updatedKategoriAkun = $kategoriAkunModel->find($id);
    if ($updatedKategoriAkun) {
      (new AkunGameService())->syncKategoriAkun($updatedKategoriAkun, $oldKode);
    }

    session()->setFlashdata("success", "Kategori akun berhasil diperbarui.");
    return redirect()->to("id-id/admin/dashboard/kategori-akun");
  }

  public function toggleKategoriAkunStatus($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $kategoriAkunModel = new KategoriAkunModel();
    $kategoriAkun = $kategoriAkunModel->find($id);

    if (!$kategoriAkun) {
      session()->setFlashdata("error", "Kategori akun tidak ditemukan.");
      return redirect()->to("id-id/admin/dashboard/kategori-akun");
    }

    $statusBaru = $kategoriAkun["status"] === "active" ? "inactive" : "active";
    $kategoriAkunModel->update($id, ["status" => $statusBaru]);
    $updatedKategoriAkun = $kategoriAkunModel->find($id);
    if ($updatedKategoriAkun) {
      (new AkunGameService())->syncKategoriAkun($updatedKategoriAkun, $updatedKategoriAkun['kode']);
    }

    session()->setFlashdata("success", "Status kategori akun berhasil diubah menjadi " . $statusBaru . ".");
    return redirect()->to("id-id/admin/dashboard/kategori-akun");
  }

  public function updateLayananAkun($id)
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

    $layananAkunModel->update($id, [
      "kategori_akun_id" => $this->request->getPost("kategori_akun_id"),
      "nama_layanan" => $this->request->getPost("nama_layanan"),
      "harga" => $this->request->getPost("harga"),
      "harga_member" => $this->request->getPost("harga_member"),
      "harga_platinum" => $this->request->getPost("harga_platinum"),
      "harga_gold" => $this->request->getPost("harga_gold"),
      "status" => $this->request->getPost("status"),
    ]);

    $updatedLayananAkun = $layananAkunModel->find($id);
    if ($updatedLayananAkun) {
      (new AkunGameService())->syncLayananAkun($updatedLayananAkun);
    }

    session()->setFlashdata("success", "Layanan akun berhasil diperbarui.");
    return redirect()->to("id-id/admin/dashboard/layanan-akun");
  }

  public function toggleLayananAkunStatus($id)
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

    $statusBaru = $layananAkun["status"] === "active" ? "inactive" : "active";
    $layananAkunModel->update($id, ["status" => $statusBaru]);
    $updatedLayananAkun = $layananAkunModel->find($id);
    if ($updatedLayananAkun) {
      (new AkunGameService())->syncLayananAkun($updatedLayananAkun);
    }

    session()->setFlashdata("success", "Status layanan akun berhasil diubah menjadi " . $statusBaru . ".");
    return redirect()->to("id-id/admin/dashboard/layanan-akun");
  }

  public function updateApk($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }

    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $produkModel = new ApkModel();
    $produk = $produkModel->find($id);

    if (!$produk) {
      session()->setFlashdata("error", "Apk tidak ditemukan");
      return redirect()->to(base_url("id-id/admin/dashboard/apk/"));
    }

    $logo = $this->request->getFile("filename");
    $logoBaru = $produk["filename"];

    if ($logo && $logo->isValid() && !$logo->hasMoved()) {
      $namaFile = $logo->getName();
      $targetPath = FCPATH . "uploads/" . $namaFile;

      if (!file_exists($targetPath)) {
        if ($produk["filename"] !== $namaFile) {
          $pathLama = FCPATH . "uploads/" . $produk["filename"];
          if (file_exists($pathLama) && is_file($pathLama)) {
            unlink($pathLama);
          }
        }

        $logo->move(FCPATH . "uploads/", $namaFile);
      }

      $logoBaru = $namaFile;
    }

    $dataUpdate = [
      "name" => $this->request->getPost("name"),
      "filename" => $logoBaru,
      "status" => $this->request->getPost("status"),
      "version" => $this->request->getPost("version"),
    ];

    $produkModel->update($id, $dataUpdate);
    session()->setFlashdata("success", "Apk berhasil diupdate");

    return redirect()->to(base_url("id-id/admin/dashboard/apk/"));
  }

  public function updateTypeMassal()
{
    if (!$this->session->has("isLogin")) {
        return redirect()->to("id-id/sign-in");
    }

    if ($this->session->get("role") != "admin") {
        return redirect()->to("/");
    }

    $ids    = $this->request->getPost("ids");
    $tipeId = $this->request->getPost("tipe");
    $logo   = $this->request->getFile("logo");

    if (empty($ids)) {
        return redirect()->back()->with(
            "error",
            "Produk belum dipilih."
        );
    }

    $produkModel  = new \App\Models\ProdukModel();
    $layananModel = new \App\Models\LayananModel();


    $dataUpdate = [];


    if (!empty($tipeId)) {

        $layanan = $layananModel->find((int)$tipeId);

        if (!$layanan) {
            return redirect()->back()->with(
                "error",
                "Layanan tidak ditemukan."
            );
        }

        $dataUpdate["tipe"] = $layanan["nama"];
    }


    if ($logo && $logo->isValid() && !$logo->hasMoved()) {

        $namaFile = $logo->getName();
        $targetPath = FCPATH . "img/produk/" . $namaFile;

        if (!file_exists($targetPath)) {
            $logo->move(FCPATH . "img/produk/", $namaFile);
        }

        $dataUpdate["logo"] = $namaFile;
    }


    if (empty($dataUpdate)) {
        return redirect()->back()->with(
            "error",
            "Tidak ada perubahan yang dipilih (layanan atau gambar)."
        );
    }


    foreach ($ids as $id) {

        $produk = $produkModel->find($id);

        if (!$produk) {
            continue;
        }


        if (isset($dataUpdate["logo"]) && !empty($produk["logo"])) {

            if ($produk["logo"] !== $dataUpdate["logo"]) {

                $pathLama = FCPATH . "img/produk/" . $produk["logo"];

                if (file_exists($pathLama) && is_file($pathLama)) {
                    unlink($pathLama);
                }
            }
        }


        $produkModel->update($id, $dataUpdate);
    }

    return redirect()
        ->to(base_url("id-id/admin/dashboard/produk"))
        ->with("success", "Layanan dan/atau gambar berhasil diterapkan ke semua produk.");
}

  public function updatePembelian($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $pembelianModel = new PembelianModel();
    $pembelian = $pembelianModel->find($id);

    if ($pembelian) {
      $dataUpdate = [
        "status_pembelian" => $this->request->getPost("status_pembelian"),
        "status_pembayaran" => $this->request->getPost("status_pembayaran"),
        "note" => $this->request->getPost("note"),
      ];

      $pembelianModel->update($id, $dataUpdate);
      session()->setFlashdata("success", "Data pembelian berhasil diupdate");

      $settings = $this->getSettingsData();

      $whatsappMessage = "*{$settings["web_title"]}*\n\n";
      $whatsappMessage .= "*Detail Pesanan*\n";
      $whatsappMessage .= "---------------------------\n";
      $whatsappMessage .= "*Invoice*: {$pembelian["order_id"]}\n";
      $whatsappMessage .= "*Produk*: {$pembelian["produk"]}\n";
      $hargaProduk = number_format($pembelian["total_pembayaran"], 0, ",", ".");
      $whatsappMessage .= "*Harga*: Rp {$hargaProduk}\n";
      $whatsappMessage .= "*Status*: {$this->request->getPost(
        "status_pembelian"
      )}\n";
      $whatsappMessage .= "---------------------------\n\n";
      $whatsappMessage .= "*Data Tujuan*\n";
      $whatsappMessage .= "---------------------------\n";
      $whatsappMessage .= "*ID*: {$pembelian["uid"]}\n";
      if ($pembelian["server"] !== "NoServer") {
        $whatsappMessage .= "*Server*: {$pembelian["server"]}\n";
      }
      if ($pembelian["nama_target"] !== "Off") {
        $whatsappMessage .= "*Nickname*: {$pembelian["nama_target"]}\n";
      }
      $whatsappMessage .= "---------------------------\n\n";
      $whatsappMessage .=
        "*Lihat Pesanan*\n" .
        base_url("id-id/invoices/" . $pembelian["order_id"]) .
        "\n\n";
      $whatsappMessage .= "*Terimakasih!*";

      $whatsapp = $pembelian["nomor_whatsapp"];
      $this->sendUserWhatsappMessage($whatsapp, $whatsappMessage);
    } else {
      session()->setFlashdata("error", "Data pembelian tidak ditemukan");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/pembelian"));
  }

  public function updatePembelianJoki($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $jokiModel = new JokiModel();
    $joki = $jokiModel->find($id);

    if ($joki) {
      $dataUpdate = [
        "status_pembelian" => $this->request->getPost("status_pembelian"),
        "status_pembayaran" => $this->request->getPost("status_pembayaran"),
        "note" => $this->request->getPost("note"),
      ];

      $jokiModel->update($id, $dataUpdate);
      session()->setFlashdata(
        "success",
        "Data pembelian joki berhasil diupdate"
      );

      $settings = $this->getSettingsData();

      $whatsappMessage = "*{$settings["web_title"]}*\n\n";
      $whatsappMessage .= "*Detail Pesanan*\n";
      $whatsappMessage .= "---------------------------\n";
      $whatsappMessage .= "*Invoice*: {$joki["order_id"]}\n";
      $whatsappMessage .= "*Produk*: {$joki["produk"]}\n";
      $hargaProduk = number_format($joki["total_pembayaran"], 0, ",", ".");
      $whatsappMessage .= "*Harga*: Rp {$hargaProduk}\n";
      $whatsappMessage .= "*Status*: {$this->request->getPost(
        "status_pembelian"
      )}\n";
      $whatsappMessage .= "---------------------------\n\n";
      $whatsappMessage .= "*Data Tujuan*\n";
      $whatsappMessage .= "---------------------------\n";
      $whatsappMessage .= "*Email*: {$joki["email_joki"]}\n";
      $whatsappMessage .= "*Password*: {$joki["password_joki"]}\n";
      $whatsappMessage .= "*Login*: {$joki["login_joki"]}\n";
      $whatsappMessage .= "*Request*: {$joki["request_joki"]}\n";
      $whatsappMessage .= "---------------------------\n\n";
      $whatsappMessage .=
        "*Lihat Pesanan*\n" .
        base_url("id-id/invoices/" . $joki["order_id"]) .
        "\n\n";
      $whatsappMessage .= "*Terimakasih!*";

      $whatsapp = $joki["nomor_whatsapp"];
      $this->sendUserWhatsappMessage($whatsapp, $whatsappMessage);
    } else {
      session()->setFlashdata("error", "Data pembelian joki tidak ditemukan");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/pembelian-joki"));
  }

  public function updateGames($id)
{
    if (!$this->session->has("isLogin")) {
        return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
        return redirect()->to("/");
    }

    $gamesModel = new GamesModel();
    $customInputModel = new CustomInputModel();

    $games = $gamesModel->find($id);
    if (!$games) {
        session()->setFlashdata("error", "Games tidak ditemukan");
        return redirect()->to(base_url("id-id/admin/dashboard/games"));
    }

    $gambar = $this->request->getFile("gambar");
    $gambarBaru = $games["gambar"];

    if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
        $namaFileBaru = time() . "-" . $gambar->getRandomName();
        $gambar->move(FCPATH . "img/games/", $namaFileBaru);

        $pathLama = FCPATH . "img/games/" . $games["gambar"];
        if (file_exists($pathLama) && is_file($pathLama)) {
            unlink($pathLama);
        }

        $gambarBaru = $namaFileBaru;
    }

    $banner = $this->request->getFile("banner");
    $bannerBaru = $games["banner"];

    if ($banner && $banner->isValid() && !$banner->hasMoved()) {
        $namaBannerBaru = time() . "-" . $banner->getRandomName();
        $banner->move(FCPATH . "img/games/", $namaBannerBaru);

        $pathLama = FCPATH . "img/games/" . $games["banner"];
        if (file_exists($pathLama) && is_file($pathLama)) {
            unlink($pathLama);
        }

        $bannerBaru = $namaBannerBaru;
    }

    $dataUpdate = [
        "nama" => $this->request->getPost("nama"),
        "sub_nama" => $this->request->getPost("sub_nama"),
        "brand" => $this->request->getPost("brand"),
        "game_type" => $this->request->getPost("game_type"),
        "slug" => $this->request->getPost("slug"),
        "kategori" => $this->request->getPost("kategori"),
        "tipe" => $this->request->getPost("tipe"),
        "tipe_target" => $this->request->getPost("tipe_target"),
        "informasi" => $this->request->getPost("informasi"),
        "panduan" => $this->request->getPost("panduan"),
        "validasi_status" => $this->request->getPost("validasi_status"),
        "validasi_kode" => $this->request->getPost("validasi_kode"),
        "gambar" => $gambarBaru,
        "banner" => $bannerBaru,
    ];

    $gamesModel->update($id, $dataUpdate);

    $oldCustom = $customInputModel->where("games_id", $id)->first();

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

    $customData = [
        "games_id" => $id,
        "field_1" => $field1,
        "field_2" => $field2,
        "field_select_title" => $this->request->getPost("inputs_2_label"),
        "field_select" => $this->request->getPost("inputs_2_value"),
    ];

    if ($oldCustom) {
        $customInputModel->where("games_id", $id)->set($customData)->update();
    } else {
        $customInputModel->insert($customData);
    }

    session()->setFlashdata("success", "Games berhasil diperbarui.");
    return redirect()->to(base_url("id-id/admin/dashboard/games"));
}


  public function updateApiProvider($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $apiProviderModel = new ApiProviderModel();
    $apiProvider = $apiProviderModel->find($id);

    if ($apiProvider) {
      $dataUpdate = [
        "api_id" => $this->request->getPost("api_id"),
        "api_key" => $this->request->getPost("api_key"),
        "private_key" => $this->request->getPost("private_key"),
        "profit" => $this->request->getPost("profit"),
        "profit_basic" => $this->request->getPost("profit_basic"),
        "profit_gold" => $this->request->getPost("profit_gold"),
        "profit_platinum" => $this->request->getPost("profit_platinum"),
      ];

      $apiProviderModel->update($id, $dataUpdate);
      session()->setFlashdata("success", "Api provider berhasil diupdate");
    } else {
      session()->setFlashdata("error", "Api provider tidak ditemukan");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/api-provider"));
  }

  public function updateUser($id)
  {
    if (
      !$this->session->has("isLogin") ||
      $this->session->get("role") !== "admin"
    ) {
      return redirect()->to("id-id/sign-in");
    }

    $userModel = new UserModel();
    $user = $userModel->find($id);

    if (!$user) {
      return redirect()
        ->to("id-id/admin/dashboard/user")
        ->with("error", "User tidak ditemukan");
    }

    if ($this->request->getMethod() === "post") {
      $data = [
        "nama" => htmlspecialchars(
          $this->request->getPost("nama"),
          ENT_QUOTES,
          "UTF-8"
        ),
        "username" => htmlspecialchars(
          $this->request->getPost("username"),
          ENT_QUOTES,
          "UTF-8"
        ),
        "email" => filter_var(
          $this->request->getPost("email"),
          FILTER_SANITIZE_EMAIL
        ),
        "balance" => (int) $this->request->getPost("balance"),
        "whatsapp" => htmlspecialchars(
          $this->request->getPost("whatsapp"),
          ENT_QUOTES,
          "UTF-8"
        ),
        "role" => htmlspecialchars(
          $this->request->getPost("role"),
          ENT_QUOTES,
          "UTF-8"
        ),
      ];

      $password = $this->request->getPost("password");
      if (!empty($password)) {
        $data["password"] = password_hash($password, PASSWORD_DEFAULT);
      }

      $userModel->update($id, $data);

      return redirect()
        ->to("id-id/admin/dashboard/user")
        ->with("success", "User berhasil diupdate");
    }

    return redirect()
      ->to("id-id/admin/dashboard/user")
      ->with("error", "Metode tidak valid");
  }

  public function updateTopup($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $topupModel = new TopupModel();
    $topup = $topupModel->find($id);

    if ($topup) {
      $dataUpdate = [
        "status" => $this->request->getPost("status"),
      ];

      $topupModel->update($id, $dataUpdate);
      session()->setFlashdata("success", "Status Top Up berhasil diupdate");
    } else {
      session()->setFlashdata("error", "Data Top Up tidak ditemukan");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/topup"));
  }

  public function updateMetode($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $metodeModel = new MetodePembayaranModel();
    $metode = $metodeModel->find($id);

    if (!$metode) {
      session()->setFlashdata("error", "Metode tidak ditemukan");
      return redirect()->to(
        base_url("id-id/admin/dashboard/metode-pembayaran")
      );
    }

    $gambar = $this->request->getFile("gambar");
    $gambarBaru = $metode["gambar"];

    if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
      $namaFileBaru = $gambar->getName();
      $pathTujuan = FCPATH . "img/metode/" . $namaFileBaru;

      if (!file_exists($pathTujuan)) {
        if ($metode["gambar"] !== $namaFileBaru) {
          $pathLama = FCPATH . "img/metode/" . $metode["gambar"];
          if (file_exists($pathLama) && is_file($pathLama)) {
            unlink($pathLama);
          }
        }

        $gambar->move(FCPATH . "img/metode/", $namaFileBaru);
      }

      $gambarBaru = $namaFileBaru;
    }

    $dataUpdate = [
      "nama" => $this->request->getPost("nama"),
      "keterangan" => $this->request->getPost("keterangan"),
      "kode" => $this->request->getPost("kode"),
      "kategori" => $this->request->getPost("kategori"),
      "gambar" => $gambarBaru,
      "provider" => $this->request->getPost("provider"),
      "web_manage" => $this->request->getPost("web_manage"),
    ];

    $metodeModel->update($id, $dataUpdate);

    session()->setFlashdata("success", "Metode berhasil diperbarui.");
    return redirect()->to(base_url("id-id/admin/dashboard/metode-pembayaran"));
  }

  public function updateBerita($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }

    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $beritaModel = new BeritaModel();
    $berita = $beritaModel->find($id);

    if (!$berita) {
      session()->setFlashdata("error", "Berita tidak ditemukan.");
      return redirect()->to(base_url("id-id/admin/dashboard/berita"));
    }

    $gambar = $this->request->getFile("gambar");
    $gambarBaruNama = $berita["gambar"];

    if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
      if ($gambar->getName() !== $berita["gambar"]) {
        $pathGambarLama = FCPATH . "img/berita/" . $berita["gambar"];
        if (file_exists($pathGambarLama) && is_file($pathGambarLama)) {
          unlink($pathGambarLama);
        }

        $newName = time() . "-" . $gambar->getRandomName();
        $gambar->move(FCPATH . "img/berita/", $newName);
        $gambarBaruNama = $newName;
      }
    }

    $dataUpdate = [
      "judul" => $this->request->getPost("judul"),
      "deskripsi" => $this->request->getPost("deskripsi"),
      "gambar" => $gambarBaruNama,
      "games" => $this->request->getPost("games"),
    ];

    $beritaModel->update($id, $dataUpdate);

    session()->setFlashdata("success", "Berita berhasil diperbarui.");
    return redirect()->to(base_url("id-id/admin/dashboard/berita"));
  }

  public function updateArticles($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $articlesModel = new SettingArticlesModel();
    $articles = $articlesModel->find($id);

    if (!$articles) {
      session()->setFlashdata("error", "User tidak ditemukan");
      return redirect()->to(base_url("id-id/admin/dashboard/berita-setting"));
    }

    $gambar = $this->request->getFile("gambar");
    $gambarBaru = $articles["gambar"];

    if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
      $namaFileBaru = $gambar->getName();
      $pathTujuan = FCPATH . "img/articles/" . $namaFileBaru;

      if (!file_exists($pathTujuan)) {
        if ($articles["gambar"] !== $namaFileBaru) {
          $pathLama = FCPATH . "img/articles/" . $articles["gambar"];
          if (file_exists($pathLama) && is_file($pathLama)) {
            unlink($pathLama);
          }
        }

        $gambar->move(FCPATH . "img/articles/", $namaFileBaru);
      }

      $gambarBaru = $namaFileBaru;
    }

    $dataUpdate = [
      "username" => $this->request->getPost("username"),
      "phone" => $this->request->getPost("phone"),
      "email" => $this->request->getPost("email"),
      "gambar" => $gambarBaru,
    ];

    $articlesModel->update($id, $dataUpdate);

    session()->setFlashdata("success", "User berhasil diperbarui.");
    return redirect()->to(base_url("id-id/admin/dashboard/berita-setting"));
  }

  public function updateTestimoni($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $reviewModel = new ReviewModel();
    $testimoni = $reviewModel->find($id);

    if (!$testimoni) {
      session()->setFlashdata("error", "Testimoni tidak ditemukan.");
      return redirect()->to(base_url("id-id/admin/dashboard/testimoni"));
    }

    $username = trim((string) $this->request->getPost("username"));
    $whatsapp = trim((string) $this->request->getPost("whatsapp"));

    if ($username === "" && $whatsapp === "") {
      session()->setFlashdata("error", "Username atau WhatsApp wajib diisi.");
      return redirect()->back()->withInput();
    }

    $reviewModel->update($id, [
      "order_id" => trim((string) $this->request->getPost("order_id")) ?: null,
      "username" => $username ?: null,
      "whatsapp" => $whatsapp ?: null,
      "game" => trim((string) $this->request->getPost("game")),
      "produk" => trim((string) $this->request->getPost("produk")),
      "rating" => (int) $this->request->getPost("rating"),
      "note" => trim((string) $this->request->getPost("note")),
      "status" => strtolower((string) $this->request->getPost("status")) === "ya" ? "ya" : "tidak",
    ]);

    session()->setFlashdata("success", "Testimoni berhasil diperbarui.");
    return redirect()->to(base_url("id-id/admin/dashboard/testimoni"));
  }

  private function sendUserWhatsappMessage($whatsapp, $whatsappMessage)
  {
    $apiProviderModel = new ApiProviderModel();
    $api = $apiProviderModel->where("kode", "Ft")->first();

    $curl = curl_init();

    $data = [
      "target" => $whatsapp,
      "message" => $whatsappMessage,
    ];

    curl_setopt_array($curl, [
      CURLOPT_URL => "https://api.fonnte.com/send",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => $data,
      CURLOPT_HTTPHEADER => ["Authorization: " . $api["api_key"]],
    ]);

    $response = curl_exec($curl);

    curl_close($curl);

    return $response;
  }
}
