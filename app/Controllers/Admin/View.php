<?php

namespace App\Controllers\Admin;

use App\Models\ProdukModel;
use App\Models\KategoriModel;
use App\Models\KategoriAkunModel;
use App\Models\LayananAkunModel;
use App\Models\LayananAkunStockModel;
use App\Models\LayananModel;
use App\Models\GamesModel;
use App\Models\BannerModel;
use App\Models\WebsiteModel;
use App\Models\TemaModel;
use App\Models\UserModel;
use App\Models\TopupModel;
use App\Models\PembelianModel;
use App\Models\JokiModel;
use App\Models\SettingArticlesModel;
use App\Models\MetodePembayaranModel;
use App\Models\BeritaModel;
use App\Models\ApiProviderModel;
use App\Models\VoucherModel;
use App\Models\PenggunaanVoucherModel;
use App\Models\ApkModel;
use App\Models\CustomInputModel;
use App\Models\ReviewModel;
use App\Controllers\BaseController;

class View extends BaseController
{
  private $envPath;
  
  public function __construct()
  {
    $this->session = session();
    $this->websiteModel = new WebsiteModel();
    $this->temaModel = new TemaModel();
    $this->apkModel = new ApkModel();
    $this->userModel = new UserModel();
    $this->pembelianModel = new PembelianModel();
    $this->topupModel = new TopupModel();
    $this->produkModel = new ProdukModel();
    $this->gamesModel = new GamesModel();
    $this->kategoriModel = new KategoriModel();
    $this->kategoriAkunModel = new KategoriAkunModel();
    $this->layananAkunModel = new LayananAkunModel();
    $this->layananAkunStockModel = new LayananAkunStockModel();
    $this->layananModel = new LayananModel();
    $this->metodePembayaranModel = new metodePembayaranModel();
    $this->beritaModel = new BeritaModel();
    $this->reviewModel = new ReviewModel();
    $this->envPath = ROOTPATH . '.env';
  }

  public function dashboard()
  {
    if (
      !$this->session->has("isLogin") ||
      $this->session->get("role") !== "admin"
    ) {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    // Transaksi Hari Ini
    $getRupiahPembelianSuksesToday = $this->pembelianModel->getTotalRupiahPembelianSuksesToday();
    $rupiahPembelianSuksesToday = $getRupiahPembelianSuksesToday;

    $getRupiahPembelianProsesToday = $this->pembelianModel->getTotalRupiahPembelianProsesToday();
    $rupiahPembelianProsesToday = $getRupiahPembelianProsesToday;

    $getRupiahPembelianPendingToday = $this->pembelianModel->getTotalRupiahPembelianPendingToday();
    $rupiahPembelianPendingToday = $getRupiahPembelianPendingToday;

    $getRupiahPembelianGagalToday = $this->pembelianModel->getTotalRupiahPembelianGagalToday();
    $rupiahPembelianGagalToday = $getRupiahPembelianGagalToday;

    $getTotalPembelianSuksesToday = $this->pembelianModel->getTotalPembelianSuksesToday();
    $totalPembelianSuksesToday = $getTotalPembelianSuksesToday;

    $getTotalPembelianProsesToday = $this->pembelianModel->getTotalPembelianProsesToday();
    $totalPembelianProsesToday = $getTotalPembelianProsesToday;

    $getTotalPembelianPendingToday = $this->pembelianModel->getTotalPembelianPendingToday();
    $totalPembelianPendingToday = $getTotalPembelianPendingToday;

    $getTotalPembelianGagalToday = $this->pembelianModel->getTotalPembelianGagalToday();
    $totalPembelianGagalToday = $getTotalPembelianGagalToday;

    $getTotalKeuntunganToday = $this->pembelianModel->getTotalKeuntunganToday();
    $totalKeuntunganToday = $getTotalKeuntunganToday;

    $getRupiahPembelianSukses = $this->pembelianModel->getTotalRupiahPembelianSukses();
    $rupiahPembelianSukses = $getRupiahPembelianSukses;

    $getRupiahPembelianProses = $this->pembelianModel->getTotalRupiahPembelianProses();
    $rupiahPembelianProses = $getRupiahPembelianProses;

    $getRupiahPembelianPending = $this->pembelianModel->getTotalRupiahPembelianPending();
    $rupiahPembelianPending = $getRupiahPembelianPending;

    $getRupiahPembelianGagal = $this->pembelianModel->getTotalRupiahPembelianGagal();
    $rupiahPembelianGagal = $getRupiahPembelianGagal;

    $getTotalPembelianSukses = $this->pembelianModel->getTotalPembelianSukses();
    $totalPembelianSukses = $getTotalPembelianSukses;

    $getTotalPembelianProses = $this->pembelianModel->getTotalPembelianProses();
    $totalPembelianProses = $getTotalPembelianProses;

    $getTotalPembelianPending = $this->pembelianModel->getTotalPembelianPending();
    $totalPembelianPending = $getTotalPembelianPending;

    $getTotalPembelianGagal = $this->pembelianModel->getTotalPembelianGagal();
    $totalPembelianGagal = $getTotalPembelianGagal;

    $getRupiahPembelian = $this->pembelianModel->getTotalRupiahPembelian();
    $rupiahPembelian = $getRupiahPembelian;

    $getTotalAmountTupupSukses = $this->topupModel->getTotalAmountTopupSukses();
    $totalAmountTupupSukses = $getTotalAmountTupupSukses;

    $getTotalTupupSukses = $this->topupModel->getTotalTopupSukses();
    $totalTupupSukses = $getTotalTupupSukses;

    $getTotalPembelian = $this->pembelianModel->getTotalPembelian();
    $totalPembelian = $getTotalPembelian;

    $getTotalKeuntungan = $this->pembelianModel->getTotalKeuntungan();
    $totalKeuntungan = $getTotalKeuntungan;

    $getTotalProduk = $this->produkModel->getTotalProduk();
    $totalProduk = $getTotalProduk;

    $getTotalMetode = $this->metodePembayaranModel->getTotalMetode();
    $totalMetode = $getTotalMetode;

    $getTotalGames = $this->gamesModel->getTotalGames();
    $totalGames = $getTotalGames;

    $getTotalKategori = $this->kategoriModel->getTotalKategori();
    $totalKategori = $getTotalKategori;
    
    $getTotalLayanan = $this->layananModel->getTotalLayanan();
    $totalLayanan = $getTotalLayanan;

    $getTotalSaldoUser = $this->userModel->getTotalSaldoUser();
    $totalSaldoUser = $getTotalSaldoUser;

    $getTotalUser = $this->userModel->getTotalUsers();
    $totalUser = $getTotalUser;

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "rupiahPembelianSuksesToday" => $rupiahPembelianSuksesToday,
      "rupiahPembelianProsesToday" => $rupiahPembelianProsesToday,
      "rupiahPembelianPendingToday" => $rupiahPembelianPendingToday,
      "rupiahPembelianGagalToday" => $rupiahPembelianGagalToday,
      "totalPembelianSuksesToday" => $totalPembelianSuksesToday,
      "totalPembelianProsesToday" => $totalPembelianProsesToday,
      "totalPembelianPendingToday" => $totalPembelianPendingToday,
      "totalPembelianGagalToday" => $totalPembelianGagalToday,
      "rupiahPembelianSukses" => $rupiahPembelianSukses,
      "rupiahPembelianProses" => $rupiahPembelianProses,
      "rupiahPembelianPending" => $rupiahPembelianPending,
      "rupiahPembelianGagal" => $rupiahPembelianGagal,
      "totalPembelian" => $totalPembelian,
      "totalPembelianSukses" => $totalPembelianSukses,
      "totalPembelianProses" => $totalPembelianProses,
      "totalPembelianPending" => $totalPembelianPending,
      "totalPembelianGagal" => $totalPembelianGagal,
      "totalKeuntunganToday" => $totalKeuntunganToday,
      "rupiahPembelian" => $rupiahPembelian,
      "totalKeuntungan" => $totalKeuntungan,
      "totalAmountTupupSukses" => $totalAmountTupupSukses,
      "totalTupupSukses" => $totalTupupSukses,
      "totalSaldoUser" => $totalSaldoUser,
      "totalUser" => $totalUser,
      "totalProduk" => $totalProduk,
      "totalMetode" => $totalMetode,
      "totalGames" => $totalGames,
      "totalKategori" => $totalKategori,
      "totalLayanan" => $totalLayanan,
    ];

    return view("admin/index", $data);
  }

  public function website()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("id-id");
    }

    $data["settings"] = $this->websiteModel->first();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "settings" => $data["settings"],
    ];

    return view("admin/pengaturan/website", $data);
  }
  
  public function cronjob()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("id-id");
    }

    $data["settings"] = $this->websiteModel->first();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "settings" => $data["settings"],
    ];

    return view("admin/cronjob", $data);
  }
  
  public function smtp()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("id-id");
    }

    $data["settings"] = $this->websiteModel->first();

    $settings = $this->getSettingsData();
    $web = $settings;
    
    $env = $this->parseEnv();

    $data = [
      "web" => $web,
      "user" => $user,
      "settings" => $data["settings"],
      "env" => $env,
    ];

    return view("admin/pengaturan/smtp", $data);
  }
  
  private function parseEnv()
    {
        $env = [];
        foreach (file($this->envPath) as $line) {
            if (strpos($line, '=') !== false) {
                list($key, $val) = explode('=', $line, 2);
                $env[trim($key)] = trim(str_replace('"', '', $val));
            }
        }
        return $env;
    }

  public function apk()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $apk = $this->apkModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "apk" => $apk,
    ];

    return view("admin/apk/index", $data);
  }

  public function produk()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("");
    }

    $produkModel = new ProdukModel();
    $produk = $produkModel->findAll();

    $gamesModel = new GamesModel();
    $games = $gamesModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "produk" => $produk,
      "games" => $games,
    ];

    return view("admin/produk/index", $data);
  }

  public function tambahProduk()
{
    if (!$this->session->has("isLogin")) {
        return redirect()->to("/");
    }

    if ($this->session->get("role") != "admin") {
        return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
        return redirect()->to("/");
    }

    $produkModel = new ProdukModel();
    $produk = $produkModel->findAll();

    $gamesModel = new GamesModel();
    $games = $gamesModel->findAll();

    $layananModel = new \App\Models\LayananModel();
    $layanan = $layananModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
        "web"     => $web,
        "user"    => $user,
        "produk"  => $produk,
        "games"   => $games,
        "layanan" => $layanan,
    ];

    return view("admin/produk/tambah", $data);
}

  public function getProduk()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $model = new ProdukModel();

    $draw = $this->request->getPost("draw");
    $start = $this->request->getPost("start");
    $length = $this->request->getPost("length");
    $search = $this->request->getPost("search")["value"];
    $searchProvider = $this->request->getPost("search_provider");

    $totalProduk = $model->getTotalProduk();
    $filteredProduk = $model->searchProduk($search, $searchProvider, $start, $length);
    $totalFilteredProduk = $model->countFilteredProduk($search, $searchProvider);

    $data = [
      "draw" => $draw,
      "user" => $user,
      "recordsTotal" => $totalProduk,
      "recordsFiltered" => $totalFilteredProduk,
      "data" => $filteredProduk,
    ];

    return $this->response->setJSON($data);
  }

  public function editProduk($id)
{
    if (!$this->session->has("isLogin")) {
        return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
        return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
        return redirect()->to("/");
    }

    $produkModel = new ProdukModel();
    $produk = $produkModel->find($id);

    $gamesModel = new GamesModel();
    $games = $gamesModel->findAll();

    $layananModel = new \App\Models\LayananModel();
    $layanan = $layananModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
        "web" => $web,
        "user" => $user,
        "produk" => $produk,
        "games" => $games,
        "layanan" => $layanan,
        "last_select" => $produk["brand"],
    ];

    return view("admin/produk/edit", $data);
}

  public function editApk($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $produkModel = new ApkModel();
    $apk = $produkModel->find($id);

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "apk" => $apk,
    ];

    return view("admin/apk/edit", $data);
  }

  public function typeMassal()
{
    if (!$this->session->has("isLogin")) {
        return redirect()->to("/");
    }

    if ($this->session->get("role") != "admin") {
        return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
        return redirect()->to("/");
    }

    $ids = explode(",", $this->request->getGet("ids"));

    $produkModel  = new ProdukModel();
    $layananModel = new LayananModel();

    $produkList = $produkModel->whereIn("id", $ids)->findAll();

    $layanan = $layananModel->orderBy("id", "ASC")->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
        "web"        => $web,
        "user"       => $user,
        "produkList" => $produkList,
        "layanan"    => $layanan
    ];
    
    return view("admin/produk/edit-type", $data);
}

  public function banner()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $bannerModel = new BannerModel();
    $banner = $bannerModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "banner" => $banner,
    ];

    return view("admin/banner/index", $data);
  }
  
  public function tema()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $temaModel = new TemaModel();
    $tema = $temaModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "tema" => $tema,
    ];

    return view("admin/pengaturan/tema", $data);
  }

  public function tambahBanner()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $bannerModel = new BannerModel();
    $banner = $bannerModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "banner" => $banner,
    ];

    return view("admin/banner/tambah", $data);
  }

  public function topup()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
    ];

    return view("admin/topup/index", $data);
  }

  public function getTopup()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $topupModel = new TopupModel();

    $draw = $this->request->getPost("draw");
    $start = $this->request->getPost("start");
    $length = $this->request->getPost("length");
    $search = $this->request->getPost("search")["value"];

    $totalTopup = $topupModel->getTotalTopupIndex();
    $filteredTopup = $topupModel->searchTopup($search, $start, $length);
    $totalFilteredTopup = $topupModel->getTotalTopupIndex();

    $data = [
      "draw" => $draw,
      "user" => $user,
      "recordsTotal" => $totalTopup,
      "recordsFiltered" => $totalFilteredTopup,
      "data" => $filteredTopup,
    ];

    return $this->response->setJSON($data);
  }

  public function editTopup($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $topupModel = new TopupModel();
    $topup = $topupModel->find($id);

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "topup" => $topup,
    ];

    return view("admin/topup/edit", $data);
  }

  public function metode()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $metodePembayaranModel = new MetodePembayaranModel();
    $metode = $metodePembayaranModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "metode" => $metode,
    ];

    return view("admin/metode/index", $data);
  }

  public function tambahMetode()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $metodePembayaranModel = new MetodePembayaranModel();
    $metode = $metodePembayaranModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "metode" => $metode,
    ];

    return view("admin/metode/tambah", $data);
  }

  public function editMetode($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $metodeModel = new MetodePembayaranModel();
    $metode = $metodeModel->find($id);

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "metode" => $metode,
    ];

    return view("admin/metode/edit", $data);
  }

  public function kategori()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $kategoriModel = new KategoriModel();
    $kategori = $kategoriModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "kategori" => $kategori,
    ];

    return view("admin/kategori/index", $data);
  }

  public function tambahKategori()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $kategoriModel = new KategoriModel();
    $kategori = $kategoriModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "kategori" => $kategori,
    ];

    return view("admin/kategori/tambah", $data);
  }

  public function kategoriAkun()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $kategoriAkun = $this->kategoriAkunModel->orderBy("id", "DESC")->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "kategoriAkun" => $kategoriAkun,
    ];

    return view("admin/kategori_akun/index", $data);
  }

  public function tambahKategoriAkun()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
    ];

    return view("admin/kategori_akun/tambah", $data);
  }

  public function editKategoriAkun($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $kategoriAkun = $this->kategoriAkunModel->find($id);
    if (!$kategoriAkun) {
      session()->setFlashdata("error", "Kategori akun tidak ditemukan.");
      return redirect()->to("id-id/admin/dashboard/kategori-akun");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "kategoriAkun" => $kategoriAkun,
    ];

    return view("admin/kategori_akun/edit", $data);
  }

  public function layananAkun()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $layananAkun = $this->layananAkunModel
      ->select('layanan_akun.*, kategori_akun.nama as kategori_akun_nama, COUNT(layanan_akun_stok.id) as total_stok')
      ->join('kategori_akun', 'kategori_akun.id = layanan_akun.kategori_akun_id', 'left')
      ->join('layanan_akun_stok', 'layanan_akun_stok.layanan_akun_id = layanan_akun.id AND layanan_akun_stok.status = "available"', 'left')
      ->groupBy('layanan_akun.id')
      ->orderBy('layanan_akun.id', 'DESC')
      ->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "layananAkun" => $layananAkun,
    ];

    return view("admin/layanan_akun/index", $data);
  }

  public function tambahLayananAkun()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "kategoriAkun" => $this->kategoriAkunModel->where('status', 'active')->findAll(),
    ];

    return view("admin/layanan_akun/tambah", $data);
  }

  public function editLayananAkun($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $layananAkun = $this->layananAkunModel->find($id);
    if (!$layananAkun) {
      session()->setFlashdata("error", "Layanan akun tidak ditemukan.");
      return redirect()->to("id-id/admin/dashboard/layanan-akun");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "layananAkun" => $layananAkun,
      "kategoriAkun" => $this->kategoriAkunModel->where('status', 'active')->findAll(),
    ];

    return view("admin/layanan_akun/edit", $data);
  }

  public function kelolaAkunLayananAkun($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $layananAkun = $this->layananAkunModel
      ->select('layanan_akun.*, kategori_akun.nama as kategori_akun_nama')
      ->join('kategori_akun', 'kategori_akun.id = layanan_akun.kategori_akun_id', 'left')
      ->where('layanan_akun.id', $id)
      ->first();

    if (!$layananAkun) {
      session()->setFlashdata("error", "Layanan akun tidak ditemukan.");
      return redirect()->to("id-id/admin/dashboard/layanan-akun");
    }

    $stokAkun = $this->layananAkunStockModel
      ->where('layanan_akun_id', $id)
      ->orderBy('id', 'DESC')
      ->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "layananAkun" => $layananAkun,
      "stokAkun" => $stokAkun,
    ];

    return view("admin/layanan_akun/kelola_akun", $data);
  }
  
  public function layanan()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $layananModel = new LayananModel();
    $layanan = $layananModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "layanan" => $layanan,
    ];

    return view("admin/layanan/index", $data);
  }

  public function tambahLayanan()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/user");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $layananModel = new LayananModel();
    $layanan = $layananModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "layanan" => $layanan,
    ];

    return view("admin/layanan/tambah", $data);
  }

  public function games()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $gamesModel = new GamesModel();
    $games = $gamesModel->findAll();
    $kategoriModel = new KategoriModel();
    $kategori = $kategoriModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "games" => $games,
      "kategori" => $kategori,
    ];

    return view("admin/games/index", $data);
  }

  public function tambahGames()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $gamesModel = new GamesModel();
    $games = $gamesModel->findAll();
    $kategoriModel = new KategoriModel();
    $kategori = $kategoriModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "games" => $games,
      "kategori" => $kategori,
    ];

    return view("admin/games/tambah", $data);
  }

public function editGames($id)
{
    if (!$this->session->has("isLogin")) {
        return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
        return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    $gamesModel = new GamesModel();
    $customInputModel = new CustomInputModel();

    $games = $gamesModel->find($id);
    if (!$games) {
        return redirect()->to("/");
    }

    // Ambil custom inputs games ini
    $custom = $customInputModel->where("games_id", $id)->first() ?? [];

    $kategoriModel = new KategoriModel();
    $kategori = $kategoriModel->findAll();

    $settings = $this->getSettingsData();

    $data = [
        "web" => $settings,
        "user" => $user,
        "games" => $games,
        "kategori" => $kategori,
        "last_select" => $games["kategori"],
        "custom" => $custom
    ];

    return view("admin/games/edit", $data);
}


  public function getGames()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $model = new GamesModel();

    $draw = $this->request->getPost("draw");
    $start = $this->request->getPost("start");
    $length = $this->request->getPost("length");
    $search = $this->request->getPost("search")["value"];

    $totalGames = $model->getTotalGames();
    $filteredGames = $model->searchGames($search, $start, $length);
    $totalFilteredGames = $model->getTotalGames();

    $data = [
      "draw" => $draw,
      "user" => $user,
      "recordsTotal" => $totalGames,
      "recordsFiltered" => $totalFilteredGames,
      "data" => $filteredGames,
    ];

    return $this->response->setJSON($data);
  }

  public function pembelian()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
    ];

    return view("admin/pembelian/index", $data);
  }

  public function pembelianJoki()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
    ];

    return view("admin/pembelian_joki/index", $data);
  }

  public function getPembelian()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $pembelianModel = new PembelianModel();

    $draw = $this->request->getPost("draw");
    $start = $this->request->getPost("start");
    $length = $this->request->getPost("length");
    $search = $this->request->getPost("search")["value"];

    $totalPembelian = $pembelianModel->getTotalPembelianIndex();
    $filteredPembelian = $pembelianModel->searchPembelian(
      $search,
      $start,
      $length
    );
    $totalFilteredPembelian = $pembelianModel->getTotalPembelianIndex();

    $data = [
      "draw" => $draw,
      "user" => $user,
      "recordsTotal" => $totalPembelian,
      "recordsFiltered" => $totalFilteredPembelian,
      "data" => $filteredPembelian,
    ];

    return $this->response->setJSON($data);
  }

  public function getPembelianJoki()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $jokiModel = new JokiModel();

    $draw = $this->request->getPost("draw");
    $start = $this->request->getPost("start");
    $length = $this->request->getPost("length");
    $search = $this->request->getPost("search")["value"];

    $totalPembelian = $jokiModel->getTotalPembelianIndex();
    $filteredPembelian = $jokiModel->searchPembelian($search, $start, $length);
    $totalFilteredPembelian = $jokiModel->getTotalPembelianIndex();

    $data = [
      "draw" => $draw,
      "user" => $user,
      "recordsTotal" => $totalPembelian,
      "recordsFiltered" => $totalFilteredPembelian,
      "data" => $filteredPembelian,
    ];

    return $this->response->setJSON($data);
  }

  public function editPembelian($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $pembelianModel = new PembelianModel();
    $pembelian = $pembelianModel->find($id);

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "pembelian" => $pembelian,
    ];

    return view("admin/pembelian/edit", $data);
  }

  public function editPembelianJoki($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $jokiModel = new JokiModel();
    $joki = $jokiModel->find($id);

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "pembelian" => $joki,
    ];

    return view("admin/pembelian_joki/edit", $data);
  }

  public function apiProvider()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $apiProviderModel = new ApiProviderModel();
    if (!$apiProviderModel->where("kode", "Pk")->first()) {
      $apiProviderModel->insert([
        "provider" => "Pakasir",
        "kode" => "Pk",
        "api_id" => "",
        "api_key" => "",
        "private_key" => "",
        "profit" => 0,
        "profit_basic" => 0,
        "profit_gold" => 0,
        "profit_platinum" => 0,
      ]);
    }
    if (!$apiProviderModel->where("kode", "AG")->first()) {
      $apiProviderModel->insert([
        "provider" => "APIGames",
        "kode" => "AG",
        "api_id" => "",
        "api_key" => "",
        "private_key" => "",
        "profit" => 0,
        "profit_basic" => 0,
        "profit_gold" => 0,
        "profit_platinum" => 0,
      ]);
    }

    $api = $apiProviderModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "api" => $api,
    ];

    return view("admin/api/index", $data);
  }

  public function editProvider($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $apiProviderModel = new ApiProviderModel();
    $api = $apiProviderModel->find($id);

    if (!$api) {
      return redirect()
        ->to("id-id/admin/dashboard/api-provider")
        ->with("error", "Provider tidak ditemukan.");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "api" => $api,
    ];

    return view("admin/api/edit", $data);
  }

  public function user()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $userModel = new UserModel();
    $users = $userModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "users" => $users,
    ];

    return view("admin/user/index", $data);
  }

  public function getUser()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $userModel = new UserModel();

    $draw = $this->request->getPost("draw");
    $start = $this->request->getPost("start");
    $length = $this->request->getPost("length");
    $search = $this->request->getPost("search")["value"];

    $totalUser = $userModel->getTotalUserIndex();
    $filteredUser = $userModel->searchUser($search, $start, $length);
    $totalFilteredUser = $userModel->getTotalUserIndex();

    $data = [
      "draw" => $draw,
      "user" => $user,
      "recordsTotal" => $totalUser,
      "recordsFiltered" => $totalFilteredUser,
      "data" => $filteredUser,
    ];

    return $this->response->setJSON($data);
  }

  public function editUser($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $userModel = new UserModel();
    $userId = $userModel->find($id);

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "userId" => $userId,
    ];

    return view("admin/user/edit", $data);
  }

  public function berita()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $berita = $this->beritaModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "berita" => $berita,
    ];

    return view("admin/berita/index", $data);
  }

  public function testimoni()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $testimoni = $this->reviewModel->orderBy("created_at", "DESC")->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    return view("admin/testimoni/index", [
      "web" => $web,
      "user" => $user,
      "testimoni" => $testimoni,
    ]);
  }

  public function tambahTestimoni()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $settings = $this->getSettingsData();

    return view("admin/testimoni/tambah", [
      "web" => $settings,
      "user" => $user,
    ]);
  }

  public function editTestimoni($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/id-id/sign-in");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $testimoni = $this->reviewModel->find($id);

    if (!$testimoni) {
      return redirect()
        ->to(base_url("id-id/admin/dashboard/testimoni"))
        ->with("error", "Testimoni tidak ditemukan.");
    }

    $settings = $this->getSettingsData();

    return view("admin/testimoni/edit", [
      "web" => $settings,
      "user" => $user,
      "testimoni" => $testimoni,
    ]);
  }

  public function tambahBerita()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $settings = $this->getSettingsData();

    return view("admin/berita/tambah", [
      "web" => $settings,
      "user" => $user,
    ]);
  }

  public function editBerita($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }

    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $berita = $this->beritaModel->find($id);

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "berita" => $berita,
    ];

    return view("admin/berita/edit", $data);
  }

  public function settingArticles()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $articlesModel = new SettingArticlesModel();
    $articles = $articlesModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "articles" => $articles,
    ];

    return view("admin/berita/index1", $data);
  }

  public function editBeritaSetting($id)
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }

    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $articlesModel = new SettingArticlesModel();
    $articles = $articlesModel->find($id);

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "articles" => $articles,
    ];

    return view("admin/berita/edit1", $data);
  }

  public function voucher()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $voucherModel = new VoucherModel();
    $voucher = $voucherModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "voucher" => $voucher,
    ];

    return view("admin/voucher/index", $data);
  }

  public function tambahVoucher()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
    ];

    return view("admin/voucher/tambah", $data);
  }

  public function penggunaVoucher()
  {
    if (!$this->session->has("isLogin")) {
      return redirect()->to("/");
    }
    if ($this->session->get("role") != "admin") {
      return redirect()->to("/");
    }

    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();

    if (!$user) {
      return redirect()->to("/");
    }

    $userVoucherModel = new PenggunaanVoucherModel();
    $penggunaVoucher = $userVoucherModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "user" => $user,
      "penggunaVoucher" => $penggunaVoucher,
    ];

    return view("admin/voucher/index1", $data);
  }
}
