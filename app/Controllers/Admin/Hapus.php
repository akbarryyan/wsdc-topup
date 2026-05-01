<?php

namespace App\Controllers\Admin;

use App\Libraries\AkunGameService;
use App\Models\UserModel;
use App\Models\PembelianModel;
use App\Models\JokiModel;
use App\Models\BannerModel;
use App\Models\ProdukModel;
use App\Models\GamesModel;
use App\Models\LayananModel;
use App\Models\KategoriModel;
use App\Models\KategoriAkunModel;
use App\Models\LayananAkunModel;
use App\Models\TopupModel;
use App\Models\MetodePembayaranModel;
use App\Models\BeritaModel;
use App\Models\VoucherModel;
use App\Models\PenggunaanVoucherModel;
use App\Models\ReviewModel;
use App\Controllers\BaseController;

class Hapus extends BaseController
{
  public function __construct()
  {
    $this->session = session();
  }

  public function hapusBanner($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $bannerModel = new BannerModel();
    $banner = $bannerModel->find($id);

    if ($banner) {
      $bannerModel->delete($id);
      session()->setFlashdata("success", "Banner berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Banner tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/banner"));
  }

  public function hapusMetode($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $metodeModel = new MetodePembayaranModel();
    $metode = $metodeModel->find($id);

    if ($metode) {
      $metodeModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Metode pembayaran berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Metode pembayaran tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/metode-pembayaran"));
  }

  public function hapusKategori($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $kategoriModel = new KategoriModel();
    $kategori = $kategoriModel->find($id);

    if ($kategori) {
      $kategoriModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Kategori berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Kategori tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/kategori"));
  }

  public function hapusKategoriAkun($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $kategoriAkunModel = new KategoriAkunModel();
    $kategoriAkun = $kategoriAkunModel->find($id);

    if ($kategoriAkun) {
      (new AkunGameService())->deleteKategoriAkun($kategoriAkun);
      $kategoriAkunModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Kategori akun berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Kategori akun tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/kategori-akun"));
  }

  public function hapusLayananAkun($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $layananAkunModel = new LayananAkunModel();
    $layananAkun = $layananAkunModel->find($id);

    if ($layananAkun) {
      (new AkunGameService())->deleteLayananAkun((int) $layananAkun["id"]);
      $layananAkunModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Layanan akun berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Layanan akun tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/layanan-akun"));
  }

  public function hapusLayanan($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $layananModel = new LayananModel();
    $layanan = $layananModel->find($id);

    if ($layanan) {
      $layananModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Layanan berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Layanan tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/layanan"));
  }
  
  public function hapusPembelian($id)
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
      $pembelianModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Data pembelian berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Data pembelian tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/pembelian"));
  }

  public function hapusPembelianJoki($id)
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
      $jokiModel->where("id", $id)->delete();
      session()->setFlashdata(
        "success",
        "Data pembelian joki berhasil dihapus."
      );
    } else {
      session()->setFlashdata("error", "Data pembelian joki tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/pembelian-joki"));
  }

  public function hapusProduk($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $produkModel = new ProdukModel();
    $produk = $produkModel->find($id);

    if ($produk) {
      $produkModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Data produk berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Data produk tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/produk"));
  }

  public function hapusGames($id)
{
    if (!$this->session->has("isLogin")) {
        return redirect()->to("id-id/sign-in");
    }

    if ($this->session->get("role") != "admin") {
        return redirect()->to("/");
    }

    $gamesModel  = new GamesModel();
    $produkModel = new ProdukModel();

    $games = $gamesModel->find($id);

    if ($games) {

        $produkModel
            ->where("brand", $games["brand"])
            ->delete();

        // HAPUS GAME
        $gamesModel->delete($id);

        session()->setFlashdata("success", "Data games dan produknya berhasil dihapus.");

    } else {
        session()->setFlashdata("error", "Data games tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/games"));
}

  public function hapusUser($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $userModel = new UserModel();
    $user = $userModel->find($id);

    if ($user) {
      $userModel->where("id", $id)->delete();
      session()->setFlashdata("success", "User berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "User tidak ditemukan.");
    }

    return redirect()->to("id-id/admin/dashboard/user");
  }

  public function hapusTopup($id)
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
      $topupModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Data Top Up berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Data Top Up tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/topup"));
  }

  public function hapusBerita($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $beritaModel = new BeritaModel();
    $berita = $beritaModel->find($id);

    if ($berita) {
      $beritaModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Berita berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Berita tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/berita"));
  }

  public function hapusTestimoni($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $reviewModel = new ReviewModel();
    $testimoni = $reviewModel->find($id);

    if ($testimoni) {
      $reviewModel->delete($id);
      session()->setFlashdata("success", "Testimoni berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Testimoni tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/testimoni"));
  }

public function hapusVoucher($id)
{
    if (!$this->session->has("isLogin")) {
        return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
        return redirect()->to("/");
    }

    $voucherModel = new VoucherModel();
    $penggunaVoucherModel = new PenggunaanVoucherModel();

    $voucher = $voucherModel->find($id);

    if ($voucher) {

        $kodeVoucher = $voucher["kode"];

        $voucherModel->delete($id);

        $penggunaVoucherModel->where("kode", $kodeVoucher)->delete();

        session()->setFlashdata("success", "Voucher & semua pengguna voucher berhasil dihapus.");
    } else {
        session()->setFlashdata("error", "Voucher tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/voucher"));
}

  public function hapusPenggunaVoucher($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $penggunaVoucherModel = new PenggunaanVoucherModel();
    $PenggunaVoucher = $penggunaVoucherModel->find($id);

    if ($PenggunaVoucher) {
      $penggunaVoucherModel->where("id", $id)->delete();
      session()->setFlashdata("success", "Pengguna voucher berhasil dihapus.");
    } else {
      session()->setFlashdata("error", "Pengguna voucher tidak ditemukan.");
    }

    return redirect()->to(base_url("id-id/admin/dashboard/pengguna-voucher"));
  }
}
