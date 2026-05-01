<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\KategoriModel;
use App\Models\ProdukModel;
use App\Models\GamesModel;
use App\Models\BannerModel;
use App\Models\PembelianModel;
use App\Models\JokiModel;
use App\Models\MetodePembayaranModel;
use App\Models\SettingArticlesModel;
use App\Models\KontakModel;
use App\Models\BeritaModel;
use App\Models\ReviewModel;
use App\Models\TemaModel;
use App\Models\VoucherModel;
use App\Models\PenggunaanVoucherModel;
use App\Models\ApkModel;
use App\Models\CustomInputModel;
use App\Models\LayananAkunStockModel;
use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class View extends BaseController
{
  protected $session;
  protected $userModel;

  public function __construct()
  {
    $this->session = session();
    $this->userModel = new UserModel();
  }

  public function show404()
  {
    $settings = $this->getSettingsData();
    $web = $settings;

    $temaModel = new TemaModel();
    $tema = $temaModel->where("status", 1)->first();

    $data = [
      "web" => $web,
      "tema" => $tema,
    ];
    return view("errors/error_404", $data);
  }

  public function index()
  {
    $userLogin = $this->session->has("isLogin");
    $username = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
    } else {
      $user = null;
    }

    $bannerModel = new BannerModel();
    $slide = $bannerModel->where("tipe", "slide")->findAll();
    $popUp = $bannerModel->where("tipe", "popup")->first();

    $ProdukModel = new ProdukModel();
    $produk = $ProdukModel->where("sts_flash_sale", "Ya")->first();

    $ApkModel = new ApkModel();
    $apk = $ApkModel->where("status", "ya")->first();

    $kategoriModel = new KategoriModel();
    $kategori = $kategoriModel->findAll();

    $reviewModel = new ReviewModel();
    $testimoni = $reviewModel
      ->groupStart()
      ->where("status", "ya")
      ->orWhere("status", "Ya")
      ->orWhere("status", "YA")
      ->groupEnd()
      ->orderBy("created_at", "DESC")
      ->findAll(12);

    $settings = $this->getSettingsData();
    $web = $settings;

    $userAgent = $_SERVER["HTTP_USER_AGENT"] ?? "";
    $isApp = false;

    if (strpos($userAgent, 'median') !== false) {
      $isApp = true;
    }

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
      "popUp" => $popUp,
      "flashsale" => $produk,
      "kategori" => $kategori,
      "slide" => $slide,
      "testimoni" => $testimoni,
      "apk" => $apk,
      "isApp" => $isApp,
    ];

    return view("index", $data);
  }

  public function detected()
  {
    $ipKeys = ["HTTP_CLIENT_IP", "HTTP_X_FORWARDED_FOR", "REMOTE_ADDR"];

    $ipv4 = null;
    $ipv6 = null;

    foreach ($ipKeys as $key) {
      if (!empty($_SERVER[$key])) {
        $ips = explode(",", $_SERVER[$key]);
        foreach ($ips as $ip) {
          $ip = trim($ip);

          if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && !$ipv4) {
            $ipv4 = $ip;
          } elseif (
            filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) &&
            !$ipv6
          ) {
            $ipv6 = $ip;
          }
        }
      }
    }

    return view("detec-ip", [
      "ipv4" => $ipv4,
      "ipv6" => $ipv6,
    ]);
  }

  public function review($orderID)
  {
    $reviewModel = new ReviewModel();
    $pembelianModel = new PembelianModel();

    $invoice = $pembelianModel->where("order_id", $orderID)->first();

    $user = null;
    $username = null;
    if ($invoice && $invoice["user_id"]) {
      $user = $this->userModel->where("id", $invoice["user_id"])->first();
      $username = $user ? $user["username"] : null;
    }

    $data = [
      "username" => $username,
      "whatsapp" => !$username ? $this->request->getPost("whatsapp") : null,
      "game" => $this->request->getPost("game"),
      "produk" => $this->request->getPost("produk"),
      "rating" => $this->request->getPost("rating"),
      "note" => $this->request->getPost("note"),
      "status" => strtolower((string) ($this->request->getPost("status") ?? "tidak")),
      "order_id" => $orderID,
    ];

    if ($reviewModel->insert($data)) {
      return redirect()
        ->back()
        ->with("success", "Review berhasil dikirim!");
    } else {
      return redirect()
        ->back()
        ->with("error", "Review gagal dikirim. Coba lagi.");
    }
  }

  public function reviewContent()
  {
    $userLogin = $this->session->has("isLogin");
    $username = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
    } else {
      $user = null;
    }

    $reviewModel = new ReviewModel();
    $reviews = $reviewModel
      ->groupStart()
      ->where("status", "ya")
      ->orWhere("status", "Ya")
      ->orWhere("status", "YA")
      ->groupEnd()
      ->orderBy("created_at", "DESC")
      ->findAll(10, 0);

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
      "reviews" => $reviews,
    ];

    return view("reviews", $data);
  }

  public function loadMoreReviews()
  {
    $offset = (int) $this->request->getGet("offset");
    $limit = 10;

    $reviewModel = new ReviewModel();
    $reviews = $reviewModel
      ->groupStart()
      ->where("status", "ya")
      ->orWhere("status", "Ya")
      ->orWhere("status", "YA")
      ->groupEnd()
      ->orderBy("created_at", "DESC")
      ->findAll($limit, $offset);

    return $this->response->setJSON($reviews);
  }

  public function getBanners()
  {
    $bannerModel = new BannerModel();
    $banner = $bannerModel->where("tipe", "slide")->findAll();

    return $this->response->setJSON($banner);
  }

  public function getFlashSale()
  {
    $produkModel = new ProdukModel();
    $currentDateTime = date("Y-m-d H:i:s");

    $produkFs = $produkModel
      ->where("sts_flash_sale", "Ya")
      ->where("status", "aktif")
      ->findAll();

    $brandFs = array_column($produkFs, "brand");

    $gamesModel = new GamesModel();

    if (!empty($brandFs)) {
      $gamesFs = $gamesModel->whereIn("brand", $brandFs)->findAll();
    } else {
      $gamesFs = [];
    }

    $data = [
      "produkFs" => $produkFs,
      "gamesFs" => $gamesFs,
    ];

    return $this->response->setJSON($data);
  }

  public function getPopularGames()
  {
    $gamesModel = new GamesModel();
    $gamesPopuler = $gamesModel
      ->where("tipe", "Populer")
      ->orderBy("created_at", "ASC")
      ->findAll();

    return $this->response->setJSON($gamesPopuler);
  }

  public function getGames()
  {
    $gamesModel = new GamesModel();
    $games = $gamesModel->orderBy("created_at", "ASC")->findAll();

    return $this->response->setJSON($games);
  }

  public function getNews()
  {
    $beritaModel = new BeritaModel();
    $berita = $beritaModel
      ->orderBy("created_at", "DESC")
      ->limit(3)
      ->find();

    $settingsModel = new SettingArticlesModel();
    $setting = $settingsModel->select("username")->first();

    $username = $setting["username"] ?? "Unknown";

    $data = [
      "berita" => $berita,
      "webSettings" => $username,
    ];

    return $this->response->setJSON($data);
  }

  public function buy($slug)
{
    $userLogin = $this->session->has("isLogin");
    $username = "";
    $userRole = "";

    if ($userLogin) {
        $username = $this->session->get("username");
        $user = $this->userModel->where("username", $username)->first();
        $userRole = $user["role"];
    } else {
        $user = null;
    }

    $gamesModel = new GamesModel();
    $customModel = new CustomInputModel();

    $games = $gamesModel->where("slug", $slug)->first();

    if (empty($games)) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    $custom = $customModel->where("games_id", $games["id"])->first();

    $db = \Config\Database::connect();

    $typeList = [];

    if (!empty($games["game_type"])) {
        $typeList = array_map("trim", explode(",", $games["game_type"]));
    }

    $sql = "
        SELECT *
        FROM produk
        WHERE status = 'aktif'
          AND BINARY brand = ?
    ";

    $params = [$games["brand"]];

    if (!empty($typeList)) {
    $placeholders = implode(",", array_fill(0, count($typeList), "?"));
    $sql .= " AND (game_type IN ($placeholders) OR game_type IS NULL)";
    $params = array_merge($params, $typeList);
}

    $sql .= " ORDER BY harga_provider ASC";

    $produk = $db->query($sql, $params)->getResultArray();

    $isPointBlankBrand =
        strcasecmp(trim((string) ($games["brand"] ?? "")), "Point Blank") === 0;
    $isVoucherPointBlankPage =
        $isPointBlankBrand &&
        (
            stripos((string) ($games["nama"] ?? ""), "Voucher Cash Point Blank") !== false ||
            stripos((string) ($games["slug"] ?? ""), "voucher") !== false
        );

    if ($isPointBlankBrand) {
        $produk = array_values(
            array_filter(
                $produk,
                static function (array $item) use ($isVoucherPointBlankPage): bool {
                    $isVoucherProduct =
                        stripos((string) ($item["nama"] ?? ""), "voucher") !== false;

                    return $isVoucherPointBlankPage
                        ? $isVoucherProduct
                        : !$isVoucherProduct;
                }
            )
        );
    }

    $layananAkunIds = array_values(
        array_filter(
            array_column($produk, "layanan_akun_id"),
            static fn($id) => !empty($id)
        )
    );

    $stokAkunMap = [];

    if (!empty($layananAkunIds)) {
        $stockModel = new LayananAkunStockModel();
        $stokRows = $stockModel
            ->select("layanan_akun_id, COUNT(id) as total_stok")
            ->whereIn("layanan_akun_id", $layananAkunIds)
            ->where("status", "available")
            ->groupBy("layanan_akun_id")
            ->findAll();

        foreach ($stokRows as $stokRow) {
            $stokAkunMap[(int) $stokRow["layanan_akun_id"]] = (int) $stokRow["total_stok"];
        }
    }

    foreach ($produk as &$p) {
        $p["ready_stock"] = !empty($p["layanan_akun_id"])
            ? ($stokAkunMap[(int) $p["layanan_akun_id"]] ?? 0)
            : null;

        if ($p["sts_flash_sale"] == "Ya") {
            switch ($userRole) {
                case "Basic":
                    $p["harga"] = $p["harga_fs_basic"];
                    break;
                case "Gold":
                    $p["harga"] = $p["harga_fs_gold"];
                    break;
                case "Platinum":
                case "admin":
                    $p["harga"] = $p["harga_fs_platinum"];
                    break;
                default:
                    $p["harga"] = $p["harga_fs"];
                    break;
            }
        } else {
            switch ($userRole) {
                case "Basic":
                    $p["harga"] = $p["harga_basic"];
                    break;
                case "Gold":
                    $p["harga"] = $p["harga_gold"];
                    break;
                case "Platinum":
                case "admin":
                    $p["harga"] = $p["harga_platinum"];
                    break;
                default:
                    $p["harga"] = $p["harga_jual"];
                    break;
            }
        }
    }

    $metodeModel = new MetodePembayaranModel();
    $metode = $metodeModel->findAll();

    $settings = $this->getSettingsData();
    $web = $settings;

    $reviewModel = new ReviewModel();
    $reviews = $reviewModel
        ->where("game", $games["brand"])
        ->groupStart()
        ->where("status", "ya")
        ->orWhere("status", "Ya")
        ->orWhere("status", "YA")
        ->groupEnd()
        ->orderBy("created_at", "DESC")
        ->limit(5)
        ->findAll();

    $totalReview = count($reviews);
    $jumlahRating = 0;
    $ratingCount = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

    function formatUlasan($number)
    {
        if ($number >= 1000000) {
            return round($number / 1000000, 2) . "jt";
        } elseif ($number >= 100000) {
            return round($number / 1000) . "rb";
        } elseif ($number >= 1000) {
            return round($number / 1000, 1) . "rb";
        } else {
            return number_format($number);
        }
    }

    foreach ($reviews as $r) {
        $rating = (int) $r["rating"];
        $jumlahRating += $rating;
        if (isset($ratingCount[$rating])) {
            $ratingCount[$rating]++;
        }
    }

    $averageRating =
        $totalReview > 0 ? round($jumlahRating / $totalReview, 2) : 0;

    $voucherModel = new VoucherModel();
    $voucher = $voucherModel->findAll();

    $data = [
        "web" => $web,
        "userLogin" => $userLogin,
        "user" => $user,
        "games" => $games,
        "produk" => $produk,
        "metode" => $metode,
        "reviews" => $reviews,
        "averageRating" => $averageRating,
        "totalReview" => formatUlasan($totalReview),
        "ratingCount" => $ratingCount,
        "styleWidth" => $totalReview,
        "voucher" => $voucher,
        "custom" => $custom
    ];

    return view("buy", $data);
}

  public function invoice($orderID)
  {
    $pembelianModel = new PembelianModel();
    $jokiModel = new JokiModel();
    $reviewModel = new ReviewModel();
    $gamesModel = new GamesModel();

    $pembelian = $pembelianModel->where("order_id", $orderID)->first();
    $joki = $jokiModel->where("order_id", $orderID)->first();

    $invoice = $pembelian ?? $joki;

    if (!$invoice) {
      throw PageNotFoundException::forPageNotFound();
    }

    $games = $gamesModel->where("brand", $invoice["games"])->first();

    $user = null;
    $username = null;

    if (!empty($invoice["user_id"])) {
      $user = $this->userModel->find($invoice["user_id"]);
      $username = $user["username"] ?? null;
    }

    if ($username) {
      $reviews = $reviewModel
        ->where("username", $username)
        ->where("order_id", $orderID)
        ->findAll();

      $hasReviewed = $reviewModel
        ->where("username", $username)
        ->where("order_id", $orderID)
        ->where("status", "ya")
        ->first();
    } else {
      $whatsapp = $invoice["nomor_whatsapp"];

      $reviews = $reviewModel
        ->where("whatsapp", $whatsapp)
        ->where("order_id", $orderID)
        ->findAll();

      $hasReviewed = $reviewModel
        ->where("whatsapp", $whatsapp)
        ->where("order_id", $orderID)
        ->where("status", "ya")
        ->first();
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => session()->get("username"),
      "user" => $user,
      "username" => $username,
      "invoice" => $invoice,
      "games" => $games,
      "reviews" => $reviews,
      "hasReviewed" => $hasReviewed,
    ];

    return view("invoice", $data);
  }

  public function history()
  {
    $userLogin = $this->session->has("isLogin");
    $username = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
    } else {
      $user = null;
    }

    $pembelianModel = new PembelianModel();
    $newTransaksi = $pembelianModel
      ->orderBy("id", "DESC")
      ->limit(10)
      ->findAll();

    if (count($newTransaksi) > 10) {
      $newTransaksi = array_slice($newTransaksi, 0, 10);
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
      "newTransaksi" => $newTransaksi,
    ];

    return view("history", $data);
  }

  public function getLatestTransactions()
  {
    $pembelianModel = new PembelianModel();
    $jokiModel = new JokiModel();

    $pembelian = $pembelianModel
      ->orderBy("created_at", "DESC")
      ->limit(10)
      ->findAll();
    $joki = $jokiModel
      ->orderBy("created_at", "DESC")
      ->limit(10)
      ->findAll();

    foreach ($pembelian as &$item) {
      $item["tipe_order"] = "Pembelian";
    }
    foreach ($joki as &$item) {
      $item["tipe_order"] = "Joki";
    }

    $allTransaksi = array_merge($pembelian, $joki);

    usort($allTransaksi, function ($a, $b) {
      return strtotime($b["created_at"]) <=> strtotime($a["created_at"]);
    });

    $latestTransaksi = array_slice($allTransaksi, 0, 10);

    echo json_encode($latestTransaksi);
  }

  public function getOrderDetails()
  {
    $orderID = $this->request->getVar("order_id");

    if (empty($orderID) || (!is_numeric($orderID) && !is_string($orderID))) {
      return $this->response->setJSON([
        "success" => false,
        "message" => "OrderID pesanan tidak valid.",
      ]);
    }

    $pembelianModel = new PembelianModel();
    $jokiModel = new JokiModel();

    $invoice = $pembelianModel->where("order_id", $orderID)->first();

    if (!$invoice) {
      $invoice = $jokiModel->where("order_id", $orderID)->first();
    }

    if ($invoice) {
      return $this->response->setJSON([
        "success" => true,
        "invoice" => $invoice,
      ]);
    } else {
      return $this->response->setJSON([
        "success" => false,
        "message" => "Pesanan tidak ditemukan.",
      ]);
    }
  }

  public function searchGames()
  {
    $gamesModel = new GamesModel();
    $keyword = $this->request->getPost("keyword");
    $data["results"] = $gamesModel->searchGamesIndex($keyword);

    return $this->response->setJSON($data);
  }

  public function kontak()
  {
    $userLogin = $this->session->has("isLogin");
    $username = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
    } else {
      $user = null;
    }

    $kontakModel = new KontakModel();
    $kontak = $kontakModel->first();

    $settings = $this->getSettingsData();
    $web = $settings;

    $siteKey = getenv("SITE_KEY");

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
      "kontak" => $kontak,
      "siteKey" => $siteKey,
    ];

    return view("kontak", $data);
  }

  public function berita($slug)
  {
    $beritaModel = new BeritaModel();
    $berita = $beritaModel->where("slug", $slug)->first();

    if (empty($berita)) {
      throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    $beritaModel->update($berita["id"], [
      "popular" => $berita["popular"] + 1,
    ]);

    $gamesModel = new GamesModel();
    $games = $gamesModel->findAll();

    $artikelPopuler = $beritaModel
      ->orderBy("popular", "DESC")
      ->orderBy("created_at", "DESC")
      ->limit(3)
      ->find();

    $relatedArticles = $beritaModel
      ->where("games", $berita["games"])
      ->where("id !=", $berita["id"])
      ->orderBy("created_at", "DESC")
      ->limit(6)
      ->find();

    $artikelTerkait = is_array($relatedArticles) ? $relatedArticles : [];

    $settings = $this->getSettingsData();
    $web = $settings;

    $settingsModel = new SettingArticlesModel();
    $webSettings = $settingsModel->first();

    $username = $webSettings ? $webSettings["username"] : "Unknown";

    $data = [
      "web" => $web,
      "games" => $games,
      "berita" => $berita,
      "artikelPopuler" => $artikelPopuler,
      "artikelTerkait" => $artikelTerkait,
      "username" => $username,
    ];

    return view("detail_berita", $data);
  }

  public function articles()
{
    $beritaModel = new BeritaModel();
    $tag  = $this->request->getGet("tag");
    $page = (int) $this->request->getGet("page") ?: 1;
    $perPage = 8;

    if ($tag) {
        $tag = strtolower(trim($tag));
        $beritaAll = $beritaModel
            ->like("games", $tag)
            ->orderBy("created_at", "DESC")
            ->findAll();
    } else {
        $beritaAll = $beritaModel
            ->orderBy("created_at", "DESC")
            ->findAll();
    }

    $total = count($beritaAll);
    $offset = ($page - 1) * $perPage;
    $berita = array_slice($beritaAll, $offset, $perPage);

    if ($page > 1 && empty($berita)) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException(
            "Halaman tidak ditemukan."
        );
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
        "web"      => $web,
        "berita"   => $berita,
        "page"     => $page,
        "total"    => $total,
        "perPage"  => $perPage,
        "tag"      => $tag,
    ];

    return view("articles", $data);
}

  public function apiDocs()
  {
    $userLogin = $this->session->has("isLogin");
    $username = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
    } else {
      $user = null;
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
    ];

    return view("api-docs", $data);
  }

  public function ketentuan()
  {
    $userLogin = $this->session->has("isLogin");
    $username = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
    } else {
      $user = null;
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
    ];

    return view("ketentuan", $data);
  }

  public function kebijakan()
  {
    $userLogin = $this->session->has("isLogin");
    $username = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
    } else {
      $user = null;
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
    ];

    return view("kebijakan", $data);
  }

  public function service()
{
  $userLogin = $this->session->has("isLogin");
  $username = "";

  if ($userLogin) {
    $username = $this->session->get("username");
    $user = $this->userModel->where("username", $username)->first();
  } else {
    $user = null;
  }

  $gamesModel = new GamesModel();
  $games = $gamesModel
    ->select("nama")
    ->groupBy("nama")
    ->orderBy("nama", "ASC")
    ->findAll();

  $produkModel = new ProdukModel();
  $produk = $produkModel->findAll();

  $metodeModel = new MetodePembayaranModel();
  $metode = $metodeModel->findAll();

  $settings = $this->getSettingsData();
  $web = $settings;

  $data = [
    "web" => $web,
    "userLogin" => $userLogin,
    "user" => $user,
    "games" => $games,
    "produk" => $produk,
    "metode" => $metode,
  ];

  return view("service", $data);
}

  public function getMyService()
{
  $nama = $this->request->getGet("nama");
  $page = (int) ($this->request->getGet("page") ?? 1);
  $limit = 10;
  $offset = ($page - 1) * $limit;

  $gamesModel = new GamesModel();
  $produkModel = new ProdukModel();

  $game = $gamesModel->where("nama", $nama)->first();

  if (!$game) {
    return $this->response->setJSON([
      "produk" => [],
      "current_page" => $page,
      "total_pages" => 0,
      "total_produk" => 0
    ]);
  }

  $brand = $game["brand"];

  $typeList = [];

  if (!empty($game["game_type"])) {
    $typeList = array_map("trim", explode(",", $game["game_type"]));
  }

  $builder = $produkModel->builder();

  $builder->where("brand", $brand);

  if (!empty($typeList)) {
    $builder->whereIn("game_type", $typeList);
  }

  $totalProduk = $builder->countAllResults(false);

  $builder->orderBy("harga_jual", "ASC");
  $builder->limit($limit, $offset);

  $produk = $builder->get()->getResultArray();

  $totalHalaman = ceil($totalProduk / $limit);

  return $this->response->setJSON([
    "produk" => $produk,
    "current_page" => $page,
    "total_pages" => $totalHalaman,
    "total_produk" => $totalProduk
  ]);
}

  public function leaderboard()
  {
    $userLogin = $this->session->has("isLogin");
    $username = "";
    $userRole = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
      $userRole = $user["role"];
    } else {
      $user = null;
    }

    $pembelianModel = new PembelianModel();
    $userModel = new UserModel();

    $todayStart = date("Y-m-d 00:00:00");
    $todayEnd = date("Y-m-d 23:59:59");

    $monday = date("Y-m-d 00:00:00", strtotime("monday this week"));
    $sunday = date("Y-m-d 23:59:59", strtotime("sunday this week"));

    $monthStart = date("Y-m-01 00:00:00");
    $monthEnd = date("Y-m-t 23:59:59");

    $leaderboardToday = $pembelianModel->getLeaderboardPembelian(
      10,
      $todayStart,
      $todayEnd
    );
    $leaderboardWeek = $pembelianModel->getLeaderboardPembelian(
      10,
      $monday,
      $sunday
    );
    $leaderboardMonth = $pembelianModel->getLeaderboardPembelian(
      10,
      $monthStart,
      $monthEnd
    );

    $appendUserData = function (&$rows) use ($userModel) {
      $filtered = [];
      foreach ($rows as $row) {
        $user = $userModel->find($row["user_id"]);
        if ($user && !empty($user["username"])) {
          $row["username"] = $user["username"];
          $filtered[] = $row;
        }
      }
      $rows = $filtered;
    };

    $settings = $this->getSettingsData();
    $web = $settings;

    $appendUserData($leaderboardToday);
    $appendUserData($leaderboardWeek);
    $appendUserData($leaderboardMonth);

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
      "leaderboardToday" => $leaderboardToday,
      "leaderboardWeek" => $leaderboardWeek,
      "leaderboardMonth" => $leaderboardMonth,
    ];

    return view("leaderboard", $data);
  }

  public function settingArticles()
  {
    $username = $this->request->getPost("username");
    $phone = $this->request->getPost("phone");
    $email = $this->request->getPost("email");

    $gambar = $this->request->getFile("gambar");
    if ($gambar->isValid() && !$gambar->hasMoved()) {
      $newName = $gambar->getRandomName();
      $gambar->move(WRITEPATH . "uploads", $newName);

      $userModel = new SettingArticlesModel();
      $data = [
        "username" => $username,
        "phone" => $phone,
        "email" => $email,
        "gambar" => $newName,
      ];
      $userModel->saveUser($data);
      return redirect()->to("/user/success");
    }

    return redirect()->to("/user/fail");
  }

  public function success()
  {
    return "Data berhasil disimpan!";
  }

  public function fail()
  {
    return "Terjadi kesalahan dalam pengiriman data!";
  }

  public function profile($username)
  {
    $userModel = new SettingArticlesModel();
    $beritaModel = new BeritaModel();
    $page = (int) $this->request->getGet("page") ?: 1;
    $perPage = 8;

    $beritaAll = $beritaModel->findAll();

    if (empty($beritaAll)) {
      throw new \CodeIgniter\Exceptions\PageNotFoundException(
        "Artikel tidak ditemukan."
      );
    }

    $total = count($beritaAll);
    $offset = ($page - 1) * $perPage;
    $berita = array_slice($beritaAll, $offset, $perPage);

    $settings = $this->getSettingsData();
    $web = $settings;

    $user = $userModel->getUser($username);

    $data = [
      "web" => $web,
      "user" => $user,
      "berita" => $berita,
      "page" => $page,
      "total" => $total,
      "perPage" => $perPage,
      "username" => $username,
    ];

    return view("redaksi", $data);
  }

  public function cekNick()
  {
    $userLogin = $this->session->has("isLogin");
    $username = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
    } else {
      $user = null;
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
    ];

    return view("cek-nickname", $data);
  }

  public function validasiPromo()
  {
    $kode = $this->request->getPost("kode");
    $idGame = $this->request->getPost("id_game");
    $nominal = $this->request->getPost("nominal");
    $kodePromo = $this->request->getPost("kode_produk");

    $voucherModel = new VoucherModel();
    $voucher = $voucherModel->where("kode", $kode)->first();

    $produkModel = new ProdukModel();
    $produk = $produkModel->where("kode_produk", $kodePromo)->first();

    $brandTersedia = $voucher["brand_tersedia"];

    if (!empty($brandTersedia)) {
      $brandVoucher = array_map(
        "trim",
        explode(",", strtolower($brandTersedia))
      );
      $produkBrand = strtolower($produk["brand"]);

      if ($produk && !in_array($produkBrand, $brandVoucher)) {
        return $this->response->setJSON([
          "status" => false,
          "msg" => "Kode diskon ini tidak berlaku untuk Produk {$produk["brand"]}.",
          "animateGif" =>
            "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
        ]);
      }
    }

    if (!$voucher) {
      return $this->response->setJSON([
        "status" => false,
        "msg" => "Kode diskon tidak valid.",
        "animateGif" =>
          "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
      ]);
    }

    if ($voucher["stok"] <= 0) {
      return $this->response->setJSON([
        "status" => false,
        "msg" => "Kode diskon sudah habis.",
        "animateGif" =>
          "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
      ]);
    }

    if (strtotime($voucher["kadaluarsa"]) < time()) {
      return $this->response->setJSON([
        "status" => false,
        "msg" =>
          "Promo tidak tersedia. Silakan hubungi layanan pelanggan untuk informasi lebih lanjut.",
        "animateGif" =>
          "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
      ]);
    }

    if ($voucher["status"] !== "aktif") {
      return $this->response->setJSON([
        "status" => false,
        "msg" => "Kode diskon sudah tidak aktif.",
        "animateGif" =>
          "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
      ]);
    }

    if ($produk && $produk["sts_flash_sale"] === "Ya") {
      return $this->response->setJSON([
        "status" => false,
        "msg" => "Layanan yang dipilih tidak dapat menggunakan diskon.",
        "animateGif" =>
          "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
      ]);
    }

    if ($nominal < $voucher["min_pembelian"]) {
      return $this->response->setJSON([
        "status" => false,
        "msg" =>
          "Diskon hanya berlaku untuk pembelian minimal Rp " .
          number_format($voucher["min_pembelian"], 0, ",", "."),
        "animateGif" =>
          "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
      ]);
    }

    if ($nominal > $voucher["max_pembelian"]) {
      return $this->response->setJSON([
        "status" => false,
        "msg" =>
          "Diskon hanya berlaku untuk pembelian maksimal Rp " .
          number_format($voucher["max_pembelian"], 0, ",", "."),
        "animateGif" =>
          "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
      ]);
    }

    $promoModel = new PenggunaanVoucherModel();
    $cekUser = $promoModel
      ->where("kode", $kode)
      ->where("id_game", $idGame)
      ->countAllResults();

    if ($cekUser >= $voucher["min_per_id"]) {
      return $this->response->setJSON([
        "status" => false,
        "msg" => "Anda sudah mencapai batas penggunaan untuk kode diskon ini.",
        "animateGif" =>
          "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
      ]);
    }

    $potongan = $nominal * ($voucher["persen_diskon"] / 100);
    $harga_akhir = $nominal - $potongan;
    return $this->response->setJSON([
      "status" => true,
      "msg" => "Kode diskon valid! Diskon {$voucher["persen_diskon"]}% diterapkan",
      "animateGif" =>
        "https://lottie.host/9cdc3db8-c6e4-42e7-b773-cb0d52866331/mHmGBms3w9.lottie",
      "potongan" => (int) $potongan,
      "harga_akhir" => $harga_akhir,
      "kode" => $kode,
    ]);
  }

  public function removePromo()
  {
    $harga01 = $this->request->getPost("harga01");
    return $this->response->setJSON([
      "status" => true,
      "msg" => "Berhasil membatalkan promo.",
      "harga01" => $harga01,
    ]);
  }

  public function sendForm()
  {
    try {
      $pelapor = $this->request->getPost("pelapor");
      $tipe = $this->request->getPost("tipe");
      $nama = $this->request->getPost("nama");
      $whatsapp = $this->request->getPost("whatsapp");
      $deskripsi = $this->request->getPost("deskripsi");
      $invoice = $this->request->getPost("invoice");
      $recaptcha = $this->request->getPost("g-recaptcha-response");

      $settings = $this->getSettingsData();
      $adminEmail = $settings["email"];

      $secretKey = getenv("SECRET_KEY");
      $curl = curl_init();
      curl_setopt_array($curl, [
        CURLOPT_URL => "https://www.google.com/recaptcha/api/siteverify",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
          "secret" => $secretKey,
          "response" => $recaptcha,
        ]),
        CURLOPT_SSL_VERIFYPEER => true,
      ]);
      $response = curl_exec($curl);
      curl_close($curl);
      $responseData = json_decode($response);
      if (!$responseData || !$responseData->success) {
        return $this->response
          ->setJSON([
            "status" => false,
            "message" => "Verifikasi reCAPTCHA gagal.",
          ])
          ->setStatusCode(400);
      }

      $invoiceBlock =
        $tipe === "Masalah Transaksi" && $invoice
          ? "<p><strong>Invoice:</strong> {$invoice}</p>"
          : "";
      $emailSubject = "Laporan - {$tipe} dari {$nama}";
      $emailBody = view("email_template", [
        "pelapor" => $pelapor,
        "tipe" => $tipe,
        "nama" => $nama,
        "whatsapp" => $whatsapp,
        "deskripsi" => nl2br($deskripsi),
        "invoiceBlock" => $invoiceBlock,
      ]);

      $email = \Config\Services::email();
      $config = [
        "protocol" => getenv("email.protocol"),
        "SMTPHost" => getenv("email.SMTPHost"),
        "SMTPUser" => getenv("email.SMTPUser"),
        "SMTPPass" => getenv("email.SMTPPass"),
        "SMTPPort" => getenv("email.SMTPPort"),
        "SMTPCrypto" => getenv("email.SMTPCrypto"),
        "mailType" => getenv("email.mailType"),
        "charset" => getenv("email.charset"),
        "wordWrap" => getenv("email.wordWrap"),
      ];
      $email->initialize($config);
      $email->setFrom(getenv("email.fromEmail"), getenv("email.fromName"));
      $email->setTo($adminEmail);
      $email->setSubject($emailSubject);
      $email->setMessage($emailBody);

      if (!$email->send()) {
        return $this->response
          ->setJSON([
            "status" => false,
            "message" =>
              "Gagal mengirim email: " . $email->printDebugger(["headers"]),
          ])
          ->setStatusCode(500);
      }

      return $this->response->setJSON([
        "status" => true,
        "message" => "Laporan berhasil dikirim.",
      ]);
    } catch (\Throwable $e) {
      return $this->response
        ->setJSON([
          "status" => false,
          "message" => "Terjadi kesalahan server: " . $e->getMessage(),
        ])
        ->setStatusCode(500);
    }
  }
}
