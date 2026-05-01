<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Override 404
$routes->set404Override("App\Controllers\View::show404");

// Redirect root ke /id-id
$routes->get("/", function () {
  return redirect()->to("/id-id");
});

$routes->get('sitemap.xml', 'Sitemap::index');
$routes->get('top-up/(:segment)', 'Seo::produk/$1');

// === CALLBACK ===
$routes->post("callback-tokopay", "Callback::callbackTokopay");
$routes->post("callback-tripay", "Callback::callbackTripay");
$routes->post("callback-sakurupiah", "Callback::callbackSakurupiah");
$routes->post("callback-duitku", "Callback::callbackDuitku");
$routes->post("callback-pakasir", "Callback::callbackPakasir");

$routes->group("api", ["namespace" => "App\Controllers"], function ($routes) {
  $routes->post("v1/profile", "Api::getProfile");
  $routes->post("v1/service", "Api::getService");
  $routes->post("v1/status", "Api::getStatus");
  $routes->post("v1/order", "Api::order");
  $routes->post("v1/nickname", "Api::apiNickname");
  $routes->post("v1/cek-whatsapp", "Api::cekWhatsapp");
});

// ===================
// AUTHENTICATION
// ===================
$routes->group(
  "id-id",
  ["namespace" => "App\Controllers\Autentikasi"],
  function ($routes) {
    $routes->get("sign-in", "Autentikasi::login");
    $routes->get("sign-in/verify-2fa", "Autentikasi::verify2FA");
    $routes->post("sign-in/validasi", "Autentikasi::validasiMasuk");
    $routes->post(
      "sign-in/validasi-verify-2fa",
      "Autentikasi::prosesVerify2FA"
    );
    $routes->get("sign-up", "Autentikasi::daftar");
    $routes->post("sign-up/validasi", "Autentikasi::validasiDaftar");
    $routes->get("forgot-password", "Autentikasi::resetPassword");
    $routes->get("verify-otp", "Autentikasi::verifikasiResetPassword");
    $routes->post(
      "validasi-forgot-password",
      "Autentikasi::validasiResetPassword"
    );
    $routes->get("verifikasi-otp", "Autentikasi::otp");
    $routes->post("validasi-otp", "Autentikasi::validasiOtp");
    $routes->get("new-password", "Autentikasi::newPassword");
    $routes->post("validasi-new-password", "Autentikasi::validasiNewPassword");
    $routes->get("logout", "Autentikasi::logout");
    $routes->get("auth/google", "Autentikasi::redirect");
    $routes->get("auth/google/callback", "Autentikasi::callback");
    $routes->get("auth/facebook/redirect", "Autentikasi::fbRedirect");
    $routes->get("auth/facebook/callback", "Autentikasi::fbCallback");
    $routes->post("settings/generateApi", "Autentikasi::generateApi");
  }
);

// ===================
// USER DASHBOARD
// ===================
$routes->group(
  "id-id/dashboard",
  ["namespace" => "App\Controllers\User"],
  function ($routes) {
    $routes->get("/", "View::dashboard");
    $routes->get("history", "View::history");
    $routes->get("settings", "View::akun");

    $routes->get("reload", "View::reload");
    $routes->get("reload/topup", "View::topup");
    $routes->post("reload/topup/prosesPayment", "Topup::prosesPayment");
    $routes->get("reload/(:any)", 'View::invoice/$1');

    $routes->post("settings/updatePassword", "Update::updatePassword");
    $routes->post("settings/updateProfil", "Update::updateProfil");
    $routes->post("settings/updateApi", "Update::updateApi");
    $routes->post("setup-f2a", "View::verifikasiAktifkan2FA");
    $routes->post("disable-f2a", "View::disable2FA");
    $routes->get("reseller/download-produk", "Topup::downloadProdukExcel");
  }
);

// ===================
// ADMIN PANEL
// ===================
$routes->group(
  "id-id/admin/dashboard",
  ["namespace" => "App\Controllers\Admin"],
  function ($routes) {
    $routes->get("/", "View::dashboard");
    $routes->get("produk", "View::produk");
    $routes->get("cronjob", "View::cronjob");
    $routes->get("smtp", "View::smtp");
    $routes->post("produk/getProduk", "View::getProduk");
    $routes->get("produk/edit/(:num)", 'View::editProduk/$1');
    $routes->get("produk/edit-gambar", "View::gambarMassal");
    $routes->get("produk/edit-type", "View::typeMassal");
    $routes->get("produk/tambah", "View::tambahProduk");
    
    $routes->post('produk/replace', 'Tambah::replace');

    $routes->get("banner", "View::banner");
    $routes->get("banner/tambah", "View::tambahBanner");

    $routes->get("kategori", "View::kategori");
    $routes->get("kategori/tambah", "View::tambahKategori");
    $routes->get("kategori-akun", "View::kategoriAkun");
    $routes->get("kategori-akun/tambah", "View::tambahKategoriAkun");
    $routes->get("kategori-akun/edit/(:num)", 'View::editKategoriAkun/$1');
    $routes->get("layanan-akun", "View::layananAkun");
    $routes->get("layanan-akun/tambah", "View::tambahLayananAkun");
    $routes->get("layanan-akun/edit/(:num)", 'View::editLayananAkun/$1');
    $routes->get("layanan-akun/kelola-akun/(:num)", 'View::kelolaAkunLayananAkun/$1');
    
    $routes->get("layanan", "View::layanan");
    $routes->get("layanan/tambah", "View::tambahLayanan");

    $routes->get("games", "View::games");
    $routes->get("games/edit/(:num)", 'View::editGames/$1');
    $routes->post("games/getGames", "View::getGames");
    $routes->get("games/tambah", "View::tambahGames");

    $routes->get("voucher", "View::voucher");
    $routes->get("voucher/tambah", "View::tambahVoucher");
    $routes->post("voucher/tambah", "Tambah::tambahVoucher");

    $routes->get("pengguna-voucher", "View::penggunaVoucher");

    $routes->get("metode-pembayaran", "View::metode");
    $routes->get("metode-pembayaran/tambah", "View::tambahMetode");
    $routes->get("metode-pembayaran/edit/(:num)", 'View::editMetode/$1');

    $routes->get("topup", "View::topup");
    $routes->post("topup/getTopup", "View::getTopup");
    $routes->get("topup/edit/(:num)", 'View::editTopup/$1');

    $routes->get("pembelian", "View::pembelian");
    $routes->post("pembelian/getPembelian", "View::getPembelian");
    $routes->get("pembelian/edit/(:num)", 'View::editPembelian/$1');

    $routes->get("pembelian-joki", "View::pembelianJoki");
    $routes->post("pembelian-joki/getPembelian", "View::getPembelianJoki");
    $routes->get("pembelian-joki/edit/(:num)", 'View::editPembelianJoki/$1');

    $routes->get("api-provider", "View::apiProvider");
    $routes->get("api-provider/edit/(:num)", 'View::editProvider/$1');

    $routes->get("website", "View::website");
    $routes->get("tema", "View::tema");

    $routes->get("user", "View::user");
    $routes->post("user/getUser", "View::getUser");
    $routes->get("user/edit/(:num)", 'View::editUser/$1');

    $routes->get("berita", "View::berita");
    $routes->get("berita-setting", "View::settingArticles");
    $routes->get("berita/tambah", "View::tambahBerita");
    $routes->get("testimoni", "View::testimoni");
    $routes->get("testimoni/tambah", "View::tambahTestimoni");
    $routes->get("testimoni/edit/(:num)", 'View::editTestimoni/$1');
    $routes->get("apk", "View::apk");
    $routes->get("apk/edit/(:num)", 'View::editApk/$1');
    $routes->get("berita/edit/(:num)", 'View::editBerita/$1');
    $routes->get("berita-setting/edit/(:num)", 'View::editBeritaSetting/$1');

    // Update
    $routes->post("website/update", "Update::updateWebsite");
    $routes->post("smtp/update", "Update::updateSmtp");
    $routes->post("apk/update/(:num)", 'Update::updateApk/$1');
    $routes->post("tema/update/(:num)", 'Update::updateTema/$1');
    $routes->post("user/update/(:num)", 'Update::updateUser/$1');
    $routes->post("produk/update/(:num)", 'Update::updateProduk/$1');
    $routes->post("kategori-akun/update/(:num)", 'Update::updateKategoriAkun/$1');
    $routes->get("kategori-akun/toggle-status/(:num)", 'Update::toggleKategoriAkunStatus/$1');
    $routes->post("layanan-akun/update/(:num)", 'Update::updateLayananAkun/$1');
    $routes->get("layanan-akun/toggle-status/(:num)", 'Update::toggleLayananAkunStatus/$1');
    $routes->post("produk/update-image", "Update::updateGambarMassal");
    $routes->post("produk/update-type", "Update::updateTypeMassal");
    $routes->post("pembelian/update/(:num)", 'Update::updatePembelian/$1');
    $routes->post(
      "pembelian-joki/update/(:num)",
      'Update::updatePembelianJoki/$1'
    );
    $routes->post("games/update/(:num)", 'Update::updateGames/$1');
    $routes->post("api-provider/update/(:num)", 'Update::updateApiProvider/$1');
    $routes->post("topup/update/(:num)", 'Update::updateTopup/$1');
    $routes->post("metode-pembayaran/update/(:num)", 'Update::updateMetode/$1');
    $routes->post("berita/update/(:num)", 'Update::updateBerita/$1');
    $routes->post("berita-setting/update/(:num)", 'Update::updateArticles/$1');
    $routes->post("testimoni/update/(:num)", 'Update::updateTestimoni/$1');

    // Tambah
    $routes->post("banner/tambah", "Tambah::tambahBanner");
    $routes->post("kategori/tambah", "Tambah::tambahKategori");
    $routes->post("kategori-akun/tambah", "Tambah::tambahKategoriAkun");
    $routes->post("layanan-akun/tambah", "Tambah::tambahLayananAkun");
    $routes->post("layanan-akun/kelola-akun/(:num)", 'Tambah::tambahStokLayananAkun/$1');
    $routes->post("layanan/tambah", "Tambah::tambahLayanan");
    $routes->post("produk/tambah", "Tambah::tambahProduk");
    $routes->post("metode/tambah", "Tambah::tambahMetode");
    $routes->post("games/tambah", "Tambah::tambahGames");
    $routes->post("berita/tambah", "Tambah::tambahBerita");
    $routes->post("testimoni/tambah", "Tambah::tambahTestimoni");

    // Hapus
    $routes->get("banner/hapus/(:segment)", 'Hapus::hapusBanner/$1');
    $routes->get("kategori/hapus/(:segment)", 'Hapus::hapusKategori/$1');
    $routes->get("kategori-akun/hapus/(:segment)", 'Hapus::hapusKategoriAkun/$1');
    $routes->get("layanan-akun/hapus/(:segment)", 'Hapus::hapusLayananAkun/$1');
    $routes->get("layanan/hapus/(:segment)", 'Hapus::hapusLayanan/$1');
    $routes->get("metode/hapus/(:segment)", 'Hapus::hapusMetode/$1');
    $routes->get("produk/hapus/(:segment)", 'Hapus::hapusProduk/$1');
    $routes->get("games/hapus/(:segment)", 'Hapus::hapusGames/$1');
    $routes->get("pembelian/hapus/(:segment)", 'Hapus::hapusPembelian/$1');
    $routes->get(
      "pembelian-joki/hapus/(:segment)",
      'Hapus::hapusPembelianJoki/$1'
    );
    $routes->get("user/hapus/(:segment)", 'Hapus::hapusUser/$1');
    $routes->get("topup/hapus/(:segment)", 'Hapus::hapusTopup/$1');
    $routes->get("berita/hapus/(:segment)", 'Hapus::hapusBerita/$1');
    $routes->get("testimoni/hapus/(:segment)", 'Hapus::hapusTestimoni/$1');

    $routes->get("voucher/hapus/(:segment)", 'Hapus::hapusVoucher/$1');
    $routes->get(
      "pengguna-voucher/hapus/(:segment)",
      'Hapus::hapusPenggunaVoucher/$1'
    );
  }
);

// ===================
// SISTEM BACKEND
// ===================
$routes->group("sistem", ["namespace" => "App\Controllers\Sistem"], function (
  $routes
) {
    $routes->get("get-produk-vip", "Sistem::getProdukVip");
    $routes->get("cron/vip", "Sistem::cronVip");
    $routes->post('webhook/vip', 'Sistem::callbackVip');
    $routes->get("get-produk-digi", "Sistem::getProdukDf");
    $routes->get("cron/digi", "Sistem::crondigi");
    $routes->get('cekstatus-df/(:segment)', 'Sistem::cekstatusDf/$1');
    $routes->post('webhook/digi', 'Sistem::callbackDf');
    $routes->get('update/status', 'Sistem::expirePembayaran');
    $routes->get('update/status/refund', 'Sistem::refundOrder');
});

// ===================
// DELETE ROUTE KHUSUS
// ===================
$routes->group("delete", ["namespace" => "App\Controllers"], function (
  $routes
) {
  $routes->get("delete-produk", "Delete::deleteAllProducts");
});

// ===================
// TIMEZONE
// ===================
$routes->get("timezone", "TimezoneController::index");

// ===================
// INVOICE DOWNLOAD
// ===================
$routes->get("download/image/(:any)", 'Download::image/$1');
$routes->get("download/apk/(:num)", 'Download::apk/$1');

// ===================
// PUBLIC ROUTES
// ===================
$routes->group("id-id", ["namespace" => "App\Controllers"], function ($routes) {
  $routes->get("/", "View::index");
  $routes->get("ip", "View::detected");
  $routes->post("BannersGet", "View::getBanners");
  $routes->post("FlashSaleGet", "View::getFlashSale");
  $routes->post("PopularGamesGet", "View::getPopularGames");
  $routes->post("GamesGet", "View::getGames");
  $routes->post("NewsGet", "View::getNews");
  $routes->get("produk/getProducts/(:segment)", 'View::getProducts/$1');
  $routes->get("articles/search", "ArticleController::searchArticles");
  $routes->post("author/save", "View::settingArticles");
  $routes->get("author/(:any)", 'View::profile/$1');
  $routes->get("articles/(:segment)", 'View::berita/$1');
  $routes->get("articles", "View::articles");
  $routes->get("invoices", "View::history");
  $routes->get("invoices/getLatestTransactions", "View::getLatestTransactions");
  $routes->match(['get','post'], 'cek-region-mlbb', 'CekRegionml::index');
  $routes->get("contact-us", "View::kontak");
  $routes->post("contact-us/kirim", "View::sendForm");
  $routes->get("terms-and-condition", "View::ketentuan");
  $routes->get("privacy-policy", "View::kebijakan");
  $routes->get("leaderboard", "View::leaderboard");
  $routes->post("getOrderDetails", "View::getOrderDetails");
  $routes->post("prosesPayment", "Order::payment");
  $routes->get("invoices/(:any)", 'View::invoice/$1');
  $routes->post("search-games", "View::searchGames");
  $routes->get("docs", "View::apiDocs");
  $routes->get("reseller", "View::service");
  $routes->get("daftar-harga", "View::daftarHarga");
  $routes->get("getMyService", "View::getMyService");
  $routes->post("cekid", "Order::cekID");
  $routes->get("reviews", "View::reviewContent");
  $routes->get("reviews/load", "View::loadMoreReviews");
  $routes->post("review/(:any)", 'View::review/$1');
  $routes->post("promo/validasi", "View::validasiPromo");
  $routes->post("promo/remove", "View::removePromo");
  $routes->post("promo/simpan", "Order::simpanPromo");
  $routes->get("cek-nickname", "View::cekNick");
  $routes->post('cek-region-ml', 'CekRegionml::index');
  $routes->get("(:segment)", 'View::buy/$1');
});
