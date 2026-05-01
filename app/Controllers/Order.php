<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Controllers\BaseController;
use App\Libraries\AkunGameService;
use App\Libraries\ApigamesNicknameService;
use App\Models\UserModel;
use App\Models\ProdukModel;
use App\Models\PembelianModel;
use App\Models\JokiModel;
use App\Models\GamesModel;
use App\Models\ApiProviderModel;
use App\Models\LayananAkunStockModel;
use App\Models\VoucherModel;
use App\Models\PenggunaanVoucherModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Log\Logger;

class Order extends BaseController
{
  protected $session;
  protected $pembelianModel;
  protected $userModel;
  protected $jokiModel;
  
  public function __construct()
  {
    $this->session = session();
    $this->pembelianModel = new PembelianModel();
    $this->userModel = new UserModel();
    $this->jokiModel = new JokiModel();
  }

  private function fulfillAkunGamePurchase(int $pembelianId): void
  {
    $result = (new AkunGameService())->fulfillPembelian($pembelianId);

    if (($result['status'] ?? null) === 'fulfilled') {
      return;
    }
  }

  public function payment()
  {
    $userModel = new UserModel();

    $userLogin = $this->session->has("isLogin");
    $username = "";

    if ($userLogin) {
      $username = $this->session->get("username");
      $user = $this->userModel->where("username", $username)->first();
    } else {
      $user = null;
    }

    $json = $this->request->getJSON();
    $uid = isset($json->uid)
      ? strip_tags(
        htmlspecialchars(html_entity_decode($json->uid, ENT_QUOTES, "UTF-8"))
      )
      : null;
    $server = isset($json->server)
      ? strip_tags(
        htmlspecialchars(html_entity_decode($json->server, ENT_QUOTES, "UTF-8"))
      )
      : null;
    $username = isset($json->username)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->username, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $productPrice = isset($json->productPrice)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->productPrice, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $productName = isset($json->productName)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->productName, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $productCode = isset($json->productCode)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->productCode, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $voucherCode = isset($json->voucherCode)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->voucherCode, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $metodeCode = isset($json->metodeCode)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->metodeCode, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $metodeName = isset($json->metodeName)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->metodeName, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $selectedPayment = isset($json->selectedPayment)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->selectedPayment, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $whatsapp = isset($json->whatsapp)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->whatsapp, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $emailJoki = isset($json->emailJoki)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->emailJoki, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $passwordJoki = isset($json->passwordJoki)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->passwordJoki, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $loginJoki = isset($json->loginJoki)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->loginJoki, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $requestJoki = isset($json->requestJoki)
      ? strip_tags(
        htmlspecialchars(
          html_entity_decode($json->requestJoki, ENT_QUOTES, "UTF-8")
        )
      )
      : null;
    $orderQuantity = isset($json->orderQuantity) ? (int) $json->orderQuantity : 1;

    $produkModel = new ProdukModel();
    $voucherModel = new VoucherModel();

    $produk = $produkModel->where("kode_produk", $productCode)->first();
    $voucher = $voucherModel->where("kode", $voucherCode)->first();

    $games = $produk["brand"];
    $hargaProvider = $produk["harga_provider"];
    $keuntungan = $produk["keuntungan"];
    $provider = $produk["provider"];
    $isAkunGameProduct = !empty($produk["layanan_akun_id"]) && $provider === "Manual";
    $gameData = (new GamesModel())->where("brand", $produk["brand"])->first();
    $gameCategory = trim((string) ($gameData["kategori"] ?? ""));
    $isTopUpProduct = $gameCategory !== "" && strcasecmp($gameCategory, "Akun Game") !== 0;
    $validasiStatus = strtoupper(trim((string) ($gameData["validasi_status"] ?? "NO")));
    $validasiKode = trim((string) ($gameData["validasi_kode"] ?? ""));
    $tipeTarget = trim((string) ($gameData["tipe_target"] ?? ""));

    if ($validasiStatus === "YA" && strcasecmp($tipeTarget, "Akun") !== 0) {
      $nicknameResult = (new ApigamesNicknameService())->check((string) $uid, $validasiKode);

      if (($nicknameResult["status"] ?? false) && !empty($nicknameResult["data"]["username"])) {
        $username = $nicknameResult["data"]["username"];
      } elseif (empty($username)) {
        $username = "Tidak ditemukan";
      }
    }

    if ($isAkunGameProduct || $isTopUpProduct) {
      $orderQuantity = max(1, min($orderQuantity, 999));

      $stockModel = new LayananAkunStockModel();
      if ($isAkunGameProduct) {
        $availableStock = $stockModel
          ->where("layanan_akun_id", $produk["layanan_akun_id"])
          ->where("status", "available")
          ->countAllResults();

        if ($availableStock < $orderQuantity) {
          return $this->response->setJSON([
            "success" => false,
            "message" => "Stok akun tidak mencukupi untuk jumlah order yang dipilih.",
          ]);
        }
      }
    } else {
      $orderQuantity = 1;
    }
    
    $userRole = $user["role"] ?? "Member";
    
    if ($produk["sts_flash_sale"] == "Ya") {
      $hargaRole = match($userRole) {
        "Basic" => $produk["harga_fs_basic"],
        "Gold" => $produk["harga_fs_gold"],
        "Platinum", "admin" => $produk["harga_fs_platinum"],
        default => $produk["harga_fs"]
      };
    } else {
      $hargaRole = match($userRole) {
        "Basic" => $produk["harga_basic"],
        "Gold" => $produk["harga_gold"],
        "Platinum", "admin" => $produk["harga_platinum"],
        default => $produk["harga_jual"]
      };
    }
    
    $hargaSatuanJual = $hargaRole;

    if (!empty($voucher) && $voucher["persen_diskon"] > 0) {
        $hargaSatuanJual = round($hargaSatuanJual * (1 - ($voucher["persen_diskon"] / 100)));
    }

    $hargaJual = $hargaSatuanJual * $orderQuantity;
    $keuntungan = $keuntungan * $orderQuantity;
    $produkDisplayName =
      $produk["nama"] . ($orderQuantity > 1 ? " ({$orderQuantity}x)" : "");

    $settings = $this->getSettingsData();

    $characters = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $code = "";

    for ($i = 0; $i < 23; $i++) {
      $randomIndex = rand(0, strlen($characters) - 1);
      $code .= $characters[$randomIndex];
    }
    $kode_unik = $code;
    $orderID = "{$settings["invoice"]}" . $kode_unik;

    if ($metodeCode == "123") {
      if (!$this->session->has("isLogin")) {
        return $this->response->setJSON([
          "success" => false,
          "message" =>
            "Anda harus login untuk menggunakan metode pembayaran Saldo!",
        ]);
      }

      if ($user["balance"] < $hargaJual) {
        return $this->response->setJSON([
          "success" => false,
          "message" => "Saldo anda tidak mencukupi",
        ]);
      } else {
        $apiProviderModel = new ApiProviderModel();

        if ($produk["provider"] == "Vip") {
          $apiVip = $apiProviderModel->where("kode", "Vip")->first();

          $apiId = $apiVip["api_id"];
          $apiKey = $apiVip["api_key"];
          $sign = md5($apiId . $apiKey);

          $data = [
            "key" => $apiKey,
            "sign" => $sign,
            "type" => "order",
            "service" => $produk["kode_produk"],
            "data_no" => $uid,
            "data_zone" => $server == "NoServer" ? "" : $server,
          ];

          $url = "https://vip-reseller.co.id/api/game-feature";

          $ch = curl_init();
          curl_setopt($ch, CURLOPT_URL, $url);
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
          curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
          curl_setopt($ch, CURLOPT_POST, 1);
          curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

          $result = curl_exec($ch);
          $responseData = json_decode($result, true);

          curl_close($ch);

          if (isset($responseData["data"])) {
            if (
              $uid === "joki" &&
              !empty($emailJoki) &&
              !empty($passwordJoki) &&
              !empty($loginJoki) &&
              !empty($requestJoki)
            ) {
              $this->jokiModel->insert([
                "user_id" => $user["id"],
                "order_id" => $orderID,
                "games" => $games,
                "produk" => $produkDisplayName,
                "kode_produk" => $produk["kode_produk"],
                "email_joki" => $emailJoki,
                "password_joki" => $passwordJoki,
                "login_joki" => $loginJoki,
                "request_joki" => $requestJoki,
                "harga_provider" => $produk["harga_provider"],
                "harga_jual" => $hargaJual,
                "keuntungan" => $keuntungan,
                "fee" => 0,
                "total_pembayaran" => $hargaJual,
                "provider" => $provider,
                "metode_pembayaran" => $metodeName,
                "kode_pembayaran" => "Pembayaran via saldo",
                "status_pembayaran" => "Paid",
                "status_pembelian" => "Proses",
                "status_refund" => "gagal",
                "nomor_whatsapp" => $whatsapp,
                "note" => "Pesanan sedang di proses",
              ]);
            } else {
              $this->pembelianModel->insert([
                "user_id" => $user["id"],
                "order_id" => $orderID,
                "trx_id" => $responseData["data"]["trxid"],
                "games" => $games,
                "produk" => $produkDisplayName,
                "kode_produk" => $produk["kode_produk"],
                "uid" => $uid,
                "server" => $server,
                "nama_target" => $username,
                "harga_provider" => $produk["harga_provider"],
                "harga_jual" => $hargaJual,
                "keuntungan" => $keuntungan,
                "fee" => 0,
                "total_pembayaran" => $hargaJual,
                "provider" => $provider,
                "metode_pembayaran" => $metodeName,
                "kode_pembayaran" => "Pembayaran via saldo",
                "status_pembayaran" => "Paid",
                "status_pembelian" => "Proses",
                "status_refund" => "gagal",
                "nomor_whatsapp" => $whatsapp,
                "note" => "Transaksi sedang di proses",
              ]);
            }

            $newBalance = floatval($user["balance"]) - floatval($hargaJual);
            $userModel->update($user["id"], ["balance" => $newBalance]);

            return $this->response->setJSON([
              "success" => true,
              "orderID" => $orderID,
            ]);
          } else {
            return $this->response->setJSON([
              "success" => false,
              "message" =>
                "Gagal kesalahan Provider, msg: " . $responseData["message"],
            ]);
          }
        } elseif ($produk["provider"] == "DF") {
          $apiDF = $apiProviderModel->where("kode", "DF")->first();

          $userdigi = $apiDF["api_id"];
          $apiKey = $apiDF["api_key"];

          $postData = [
            "username" => $userdigi,
            "buyer_sku_code" => $produk["kode_produk"],
            "customer_no" =>
              $server === "NoServer"
                ? strval($uid)
                : strval($uid) . strval($server),
            "ref_id" => $orderID,
            "sign" => md5($userdigi . $apiKey . strval($orderID)),
          ];

          $ch = curl_init("https://api.digiflazz.com/v1/transaction");
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
          curl_setopt($ch, CURLOPT_POST, 1);
          curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
          curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
          ]);

          $response = curl_exec($ch);
$responseData = json_decode($response, true);
curl_close($ch);

if (isset($responseData["data"])) {

    $statusDf  = $responseData["data"]["status"] ?? "";
    $messageDf = $responseData["data"]["message"] ?? "";

    if ($statusDf == "Sukses") {
        $statusPembelian = "Sukses";
    } elseif ($statusDf == "Gagal" || stripos($messageDf, "harga seller") !== false) {
        $statusPembelian = "Gagal";
    } else {
        $statusPembelian = "Proses";
    }

    if (
        $uid === "joki" &&
        !empty($emailJoki) &&
        !empty($passwordJoki) &&
        !empty($loginJoki) &&
        !empty($requestJoki)
    ) {
        $this->jokiModel->insert([
            "user_id" => $user["id"],
            "order_id" => $orderID,
            "games" => $games,
            "produk" => $produkDisplayName,
            "kode_produk" => $produk["kode_produk"],
            "email_joki" => $emailJoki,
            "password_joki" => $passwordJoki,
            "login_joki" => $loginJoki,
            "request_joki" => $requestJoki,
            "harga_provider" => $produk["harga_provider"],
            "harga_jual" => $hargaJual,
            "keuntungan" => $keuntungan,
            "fee" => 0,
            "total_pembayaran" => $hargaJual,
            "provider" => $provider,
            "metode_pembayaran" => $metodeName,
            "kode_pembayaran" => "Pembayaran via saldo",
            "status_pembayaran" => "Paid",
            "status_pembelian" => $statusPembelian,
            "status_refund" => "gagal",
            "nomor_whatsapp" => $whatsapp,
            "note" => $messageDf,
        ]);
    } else {
        $this->pembelianModel->insert([
            "user_id" => $user["id"],
            "order_id" => $orderID,
            "games" => $games,
            "produk" => $produkDisplayName,
            "kode_produk" => $produk["kode_produk"],
            "uid" => $uid,
            "server" => $server,
            "nama_target" => $username,
            "harga_provider" => $produk["harga_provider"],
            "harga_jual" => $hargaJual,
            "keuntungan" => $keuntungan,
            "fee" => 0,
            "total_pembayaran" => $hargaJual,
            "provider" => $provider,
            "metode_pembayaran" => $metodeName,
            "kode_pembayaran" => "Pembayaran via saldo",
            "status_pembayaran" => "Paid",
            "status_pembelian" => $statusPembelian,
            "status_refund" => "gagal",
            "nomor_whatsapp" => $whatsapp,
            "note" => $messageDf,
        ]);
    }

    $newBalance = floatval($user["balance"]) - floatval($hargaJual);
    $userModel->update($user["id"], ["balance" => $newBalance]);

    return $this->response->setJSON([
        "success" => true,
        "orderID" => $orderID,
    ]);

} else {

    return $this->response->setJSON([
        "success" => false,
        "message" => "Tidak ada respon dari server Digiflazz",
    ]);

}
        } elseif ($produk["provider"] == "Manual") {
          if (
            $uid === "joki" &&
            !empty($emailJoki) &&
            !empty($passwordJoki) &&
            !empty($loginJoki) &&
            !empty($requestJoki)
          ) {
            $this->jokiModel->insert([
              "user_id" => $user["id"],
              "order_id" => $orderID,
              "games" => $games,
              "produk" => $produkDisplayName,
              "kode_produk" => $produk["kode_produk"],
              "email_joki" => $emailJoki,
              "password_joki" => $passwordJoki,
              "login_joki" => $loginJoki,
              "request_joki" => $requestJoki,
              "harga_provider" => $produk["harga_provider"],
              "harga_jual" => $hargaJual,
              "keuntungan" => $keuntungan,
              "fee" => 0,
              "total_pembayaran" => $hargaJual,
              "provider" => $provider,
              "metode_pembayaran" => $metodeName,
              "kode_pembayaran" => "Pembayaran via saldo",
              "status_pembayaran" => "Paid",
              "status_pembelian" => "Proses",
              "status_refund" => "gagal",
              "nomor_whatsapp" => $whatsapp,
              "note" => "Pesanan sedang di proses",
            ]);
          } else {
            $this->pembelianModel->insert([
              "user_id" => $user["id"],
              "order_id" => $orderID,
              "games" => $games,
              "produk" => $produkDisplayName,
              "kode_produk" => $produk["kode_produk"],
              "uid" => $uid,
              "server" => $server,
              "nama_target" => $username,
              "harga_provider" => $produk["harga_provider"],
              "harga_jual" => $hargaJual,
              "keuntungan" => $keuntungan,
              "fee" => 0,
              "total_pembayaran" => $hargaJual,
              "provider" => $provider,
              "metode_pembayaran" => $metodeName,
              "kode_pembayaran" => "Pembayaran via saldo",
              "status_pembayaran" => "Paid",
              "status_pembelian" => "Proses",
              "status_refund" => "gagal",
              "nomor_whatsapp" => $whatsapp,
              "note" => "Pesanan sedang di proses",
            ]);

            $this->fulfillAkunGamePurchase((int) $this->pembelianModel->getInsertID());
          }

          $newBalance = floatval($user["balance"]) - floatval($hargaJual);
          $userModel->update($user["id"], ["balance" => $newBalance]);

          return $this->response->setJSON([
            "success" => true,
            "orderID" => $orderID,
          ]);
        } else {
          return $this->response->setJSON([
            "success" => false,
            "message" => "Provider tidak di temukan, hubungi administrator!.",
          ]);
        }
      }
    } elseif ($selectedPayment == "tokopay") {
      $apiProviderModel = new ApiProviderModel();
      $api = $apiProviderModel->where("kode", "Pd")->first();

      $merchant = $api["api_id"];
      $metode = $metodeCode;
      $secret = $api["api_key"];
      $ref_id = $orderID;
      $nominal = $hargaJual;

      $ch = curl_init();

      $apiUrl = "https://api.tokopay.id";

      $url =
        $apiUrl .
        "/v1/order?merchant=$merchant&secret=$secret&ref_id=$ref_id&nominal=$nominal&metode=$metode";

      curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
      ]);

      $response = curl_exec($ch);

      if (curl_errno($ch)) {
        echo "Error:" . curl_error($ch);
      }

      curl_close($ch);

      $responseData = json_decode($response, true);

      if (isset($responseData["data"])) {
        $batas_pembayaran_creat = new \DateTime();
        $batas_pembayaran_creat->modify("+30 minutes");
        $batas_pembayaran = $batas_pembayaran_creat->format("Y-m-d H:i:s");

        if (
          $uid === "joki" &&
          !empty($emailJoki) &&
          !empty($passwordJoki) &&
          !empty($loginJoki) &&
          !empty($requestJoki)
        ) {
          $this->jokiModel->insert([
            "user_id" => empty($user["id"]) ? "Tidak Login" : $user["id"],
            "order_id" => $ref_id,
            "games" => $games,
            "produk" => $produkDisplayName,
            "kode_produk" => $produk["kode_produk"],
            "email_joki" => $emailJoki,
            "password_joki" => $passwordJoki,
            "login_joki" => $loginJoki,
            "request_joki" => $requestJoki,
            "harga_provider" => $produk["harga_provider"],
            "harga_jual" => $hargaJual,
            "keuntungan" => $keuntungan,
            "fee" =>
              $responseData["data"]["total_bayar"] -
              $responseData["data"]["total_diterima"],
            "total_pembayaran" => $responseData["data"]["total_bayar"],
            "provider" => $provider,
            "metode_pembayaran" => $metodeName,
            "metode_kode" => $metode,
            "kode_pembayaran" =>
              $responseData["data"]["nomor_va"] ??
              ($responseData["data"]["checkout_url"] ??
                ($responseData["data"]["qr_link"] ??
                  $responseData["data"]["checkout_url"])),
            "status_pembayaran" => "Unpaid",
            "batas_pembayaran" => $batas_pembayaran,
            "cara_bayar" => $responseData["data"]["panduan_pembayaran"],
            "status_pembelian" => "Pending",
            "nomor_whatsapp" => $whatsapp,
            "note" =>
              "Silakan untuk melakukan pembayaran dengan metode yang kamu pilih.",
          ]);
        } else {
          $this->pembelianModel->insert([
            "user_id" => empty($user["id"]) ? "Tidak Login" : $user["id"],
            "order_id" => $ref_id,
            "games" => $games,
            "produk" => $produkDisplayName,
            "kode_produk" => $produk["kode_produk"],
            "uid" => $uid,
            "server" => $server,
            "nama_target" => $username,
            "harga_provider" => $produk["harga_provider"],
            "harga_jual" => $hargaJual,
            "keuntungan" => $keuntungan,
            "fee" =>
              $responseData["data"]["total_bayar"] -
              $responseData["data"]["total_diterima"],
            "total_pembayaran" => $responseData["data"]["total_bayar"],
            "provider" => $provider,
            "metode_pembayaran" => $metodeName,
            "metode_kode" => $metode,
            "kode_pembayaran" =>
              $responseData["data"]["nomor_va"] ??
              ($responseData["data"]["checkout_url"] ??
                ($responseData["data"]["qr_link"] ??
                  $responseData["data"]["checkout_url"])),
            "status_pembayaran" => "Unpaid",
            "batas_pembayaran" => $batas_pembayaran,
            "cara_bayar" => $responseData["data"]["panduan_pembayaran"],
            "status_pembelian" => "Pending",
            "nomor_whatsapp" => $whatsapp,
            "note" =>
              "Silakan untuk melakukan pembayaran dengan metode yang kamu pilih.",
          ]);
        }

        $whatsappMessage = "*{$settings["web_title"]}*\n\n";
        $whatsappMessage .= "*Detail Pesanan*\n";
        $whatsappMessage .= "---------------------------\n";
        $whatsappMessage .= "*Invoice*: {$ref_id}\n";
        $whatsappMessage .= "*Produk*: {$produk["nama"]}\n";
        $hargaProduk = number_format($nominal, 0, ",", ".");
        $whatsappMessage .= "*Harga*: Rp {$hargaProduk}\n";
        $whatsappMessage .= "*Status*: Menunggu Pembayaran\n";
        $whatsappMessage .= "---------------------------\n\n";
        $whatsappMessage .= "*Data Tujuan*\n";
        $whatsappMessage .= "---------------------------\n";
        $whatsappMessage .= "*ID*: {$uid}\n";
        if ($server !== "NoServer") {
          $whatsappMessage .= "*Server*: {$server}\n";
        }
        if ($username !== "Off") {
          $whatsappMessage .= "*Nickname*: {$username}\n";
        }
        $whatsappMessage .= "---------------------------\n\n";
        $whatsappMessage .=
          "Harap lakukan pembayaran agar pesanan anda dapat di proses.\n\n";
        $whatsappMessage .=
          "*Lihat Pesanan*\n" . base_url("id-id/invoices/" . $ref_id) . "\n\n";
        $whatsappMessage .= "*Terimakasih!*";

        $this->sendUserWhatsappMessage($whatsapp, $whatsappMessage);

        if (isset($responseData["data"])) {
          $this->session->setFlashdata(
            "success",
            "Pembelian berhasil, silakan lakukan pembayaran."
          );

          return $this->response->setJSON([
            "success" => true,
            "orderID" => $ref_id,
          ]);
        } else {
          return $this->response->setJSON([
            "success" => false,
            "message" => "Error: Data pembayaran tidak valid.",
          ]);
        }
      } else {
        return $this->response->setJSON([
          "success" => false,
          "message" => $responseData["error_msg"],
        ]);
      }
    } elseif ($selectedPayment == "tripay") {
      $apiProviderModel = new ApiProviderModel();
      $api = $apiProviderModel->where("kode", "Tp")->first();

      $merchantCode = $api["api_id"];
      $apiKey = $api["api_key"];
      $privateKey = $api["private_key"];
      $merchantRef = $orderID;
      $method = $metodeCode;

      $data = [
        "method" => $method,
        "merchant_ref" => $merchantRef,
        "amount" => $hargaJual,
        "customer_name" => $username ?? "Achill",
        "customer_email" => "rkhoerudin60@gmail.com",
        "customer_phone" => $whatsapp,
        "order_items" => [
          [
            "sku" => $produk["kode_produk"],
            "name" => $produk["nama"],
            "price" => $hargaSatuanJual,
            "quantity" => $orderQuantity,
          ],
        ],
        "callback_url" => base_url("callback-tripay"),
        "return_url" => base_url("id-id/invoices/") . $merchantRef,
        "expired_time" => time() + 30 * 60,
        "signature" => hash_hmac(
          "sha256",
          $merchantCode . $merchantRef . $hargaJual,
          $privateKey
        ),
      ];

      // CURL ke Tripay
      $ch = curl_init();
      curl_setopt_array($ch, [
        CURLOPT_FRESH_CONNECT => true,
        CURLOPT_URL => "https://tripay.co.id/api/transaction/create",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => false,
        CURLOPT_HTTPHEADER => ["Authorization: Bearer " . $apiKey],
        CURLOPT_FAILONERROR => false,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
      ]);

      $response = curl_exec($ch);
      $error = curl_error($ch);
      curl_close($ch);

      if ($error) {
        return $this->response->setJSON([
          "success" => false,
          "message" => "CURL Error: $error",
        ]);
      }

      $responseData = json_decode($response, true);

      if (!isset($responseData["data"])) {
        return $this->response->setJSON([
          "success" => false,
          "message" =>
            $responseData["message"] ?? "Gagal membuat transaksi di Tripay.",
        ]);
      }

      $batas_pembayaran = date("Y-m-d H:i:s", time() + 30 * 60);
      $paymentData = $responseData["data"];

      $kodePembayaran = !empty($paymentData["pay_code"])
        ? $paymentData["pay_code"]
        : (!empty($paymentData["qr_url"])
          ? $paymentData["qr_url"]
          : $paymentData["checkout_url"]);

      $fee = $paymentData["total_fee"] ?? 0;
      $totalBayar = $paymentData["amount"] ?? $hargaJual;

      if ($uid === "joki" && !empty($emailJoki)) {
        $this->jokiModel->insert([
          "user_id" => $user["id"] ?? "Tidak Login",
          "order_id" => $merchantRef,
          "games" => $games,
          "produk" => $produkDisplayName,
          "kode_produk" => $produk["kode_produk"],
          "email_joki" => $emailJoki,
          "password_joki" => $passwordJoki,
          "login_joki" => $loginJoki,
          "request_joki" => $requestJoki,
          "harga_provider" => $produk["harga_provider"],
          "harga_jual" => $hargaJual,
          "keuntungan" => $keuntungan,
          "fee" => $fee,
          "total_pembayaran" => $totalBayar,
          "provider" => $provider,
          "metode_pembayaran" => $metodeName,
          "metode_kode" => $method,
          "kode_pembayaran" => $kodePembayaran,
          "status_pembayaran" => "Unpaid",
          "batas_pembayaran" => $batas_pembayaran,
          "cara_bayar" => isset($paymentData["instructions"])
            ? implode(
              "\n",
              array_merge(
                ...array_column($paymentData["instructions"], "steps")
              )
            )
            : "",
          "status_pembelian" => "Pending",
          "nomor_whatsapp" => $whatsapp,
          "note" => "Silakan melakukan pembayaran sesuai metode yang dipilih.",
        ]);
      } else {
        $this->pembelianModel->insert([
          "user_id" => $user["id"] ?? "Tidak Login",
          "order_id" => $merchantRef,
          "games" => $games,
          "produk" => $produkDisplayName,
          "kode_produk" => $produk["kode_produk"],
          "uid" => $uid,
          "server" => $server,
          "nama_target" => $username,
          "harga_provider" => $produk["harga_provider"],
          "harga_jual" => $hargaJual,
          "keuntungan" => $keuntungan,
          "fee" => $fee,
          "total_pembayaran" => $totalBayar,
          "provider" => $provider,
          "metode_pembayaran" => $metodeName,
          "metode_kode" => $method,
          "kode_pembayaran" => $kodePembayaran,
          "status_pembayaran" => "Unpaid",
          "batas_pembayaran" => $batas_pembayaran,
          "cara_bayar" => isset($paymentData["instructions"])
            ? implode(
              "\n",
              array_merge(
                ...array_column($paymentData["instructions"], "steps")
              )
            )
            : "",
          "status_pembelian" => "Pending",
          "nomor_whatsapp" => $whatsapp,
          "note" =>
            "Silakan melakukan pembayaran sesuai metode yang kamu pilih.",
        ]);
      }

      $hargaProduk = number_format($hargaJual, 0, ",", ".");
      $whatsappMessage = "*{$settings["web_title"]}*\n\n";
      $whatsappMessage .= "*Detail Pesanan*\n";
      $whatsappMessage .= "---------------------------\n";
      $whatsappMessage .= "*Invoice*: {$merchantRef}\n";
      $whatsappMessage .= "*Produk*: {$produk["nama"]}\n";
      $whatsappMessage .= "*Harga*: Rp {$hargaProduk}\n";
      $whatsappMessage .= "*Status*: Menunggu Pembayaran\n";
      $whatsappMessage .= "---------------------------\n\n";
      $whatsappMessage .= "*Data Tujuan*\n";
      $whatsappMessage .= "---------------------------\n";
      $whatsappMessage .= "*ID*: {$uid}\n";
      if ($server !== "NoServer") {
        $whatsappMessage .= "*Server*: {$server}\n";
      }
      if ($username !== "Off") {
        $whatsappMessage .= "*Nickname*: {$username}\n";
      }
      $whatsappMessage .= "---------------------------\n\n";
      $whatsappMessage .=
        "Harap lakukan pembayaran agar pesanan kamu dapat diproses.\n\n";
      $whatsappMessage .=
        "*Lihat Invoice:* " .
        base_url("id-id/invoices/" . $merchantRef) .
        "\n\n";
      $whatsappMessage .= "*Terima kasih!*";

      $this->sendUserWhatsappMessage($whatsapp, $whatsappMessage);

      return $this->response->setJSON([
        "success" => true,
        "orderID" => $merchantRef,
        "payment_url" => $paymentData["checkout_url"] ?? "",
      ]);
    } elseif ($selectedPayment == "duitku") {
        $apiProviderModel = new ApiProviderModel();
        $api = $apiProviderModel->where("kode", "Dk")->first();
      
        $merchantCode = $api["api_id"];
        $apiKey = $api["api_key"];
        $merchantRef = $orderID;
        $method = $metodeCode;
        $signature = md5($merchantCode . $merchantRef . $hargaJual . $apiKey);
    
        $payload = [
            "merchantCode" => $merchantCode,
            "paymentAmount" => (int)$hargaJual,
            "paymentMethod" => $method,
            "merchantOrderId" => $merchantRef,
            "productDetails" => $produkDisplayName,
            "customerVaName" => $username ?? "Customer",
            "email" => "test@test.com",
            "phoneNumber" => $whatsapp,
            "itemDetails" => [
                [
                    "name" => $produkDisplayName,
                    "price" => (int)$hargaSatuanJual,
                    "quantity" => $orderQuantity
                ]
            ],
            "callbackUrl" => base_url("callback-duitku"),
            "returnUrl" => base_url("id-id/invoices/" . $merchantRef),
            "signature" => $signature,
            "expiryPeriod" => 30
        ];
    
        $ch = curl_init("https://passport.duitku.com/webapi/api/merchant/v2/inquiry");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json"
            ],
            CURLOPT_POSTFIELDS => json_encode($payload)
        ]);
        
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
    
        if ($error) {
            return $this->response->setJSON(["success" => false, "message" => $error]);
        }
    
        $res = json_decode($response, true);
        
        
        if (
            !isset($res["paymentUrl"]) &&
            !isset($res["qrString"]) &&
            !isset($res["vaNumber"])
        ) {
            return $this->response->setJSON([
                "success" => false,
                "message" => $res["message"] ?? "Transaksi gagal",
                "debug" => $res
            ]);
        }
        
        $kodePembayaran = $res["qrString"]
            ?? $res["paymentUrl"]
            ?? $res["vaNumber"]
            ?? "";


        $reference = $res["reference"] ?? $merchantRef;
        $totalBayar = $res["amount"] ?? $hargaJual;
        $fee = 0;
    
        $batas_pembayaran = date("Y-m-d H:i:s", time() + 30 * 60);
    
        if ($uid === "joki" && !empty($emailJoki)) {
          $this->jokiModel->insert([
            "user_id" => $user["id"] ?? "Tidak Login",
            "order_id" => $merchantRef,
            "games" => $games,
            "produk" => $produkDisplayName,
            "kode_produk" => $produk["kode_produk"],
            "email_joki" => $emailJoki,
            "password_joki" => $passwordJoki,
            "login_joki" => $loginJoki,
            "request_joki" => $requestJoki,
            "harga_provider" => $produk["harga_provider"],
            "harga_jual" => $hargaJual,
            "keuntungan" => $keuntungan,
            "fee" => $fee,
            "total_pembayaran" => $totalBayar,
            "provider" => $provider,
            "metode_pembayaran" => $metodeName,
            "metode_kode" => $metodeCode,
            "kode_pembayaran" => $kodePembayaran,
            "status_pembayaran" => "Unpaid",
            "batas_pembayaran" => $batas_pembayaran,
            "cara_bayar" =>
              "<p>Silakan melakukan pembayaran sesuai metode yang dipilih.</p>",
            "status_pembelian" => "Pending",
            "nomor_whatsapp" => $whatsapp,
            "note" =>
              "Silakan melakukan pembayaran sesuai metode yang dipilih.",
          ]);
        } else {
          $this->pembelianModel->insert([
            "user_id" => $user["id"] ?? "Tidak Login",
            "order_id" => $merchantRef,
            "games" => $games,
            "produk" => $produkDisplayName,
            "kode_produk" => $produk["kode_produk"],
            "uid" => $uid,
            "server" => $server,
            "nama_target" => $username,
            "harga_provider" => $produk["harga_provider"],
            "harga_jual" => $hargaJual,
            "keuntungan" => $keuntungan,
            "fee" => $fee,
            "total_pembayaran" => $totalBayar,
            "provider" => $provider,
            "metode_pembayaran" => $metodeName,
            "metode_kode" => $metodeCode,
            "kode_pembayaran" => $kodePembayaran,
            "status_pembayaran" => "Unpaid",
            "batas_pembayaran" => $batas_pembayaran,
            "cara_bayar" =>
              "<p>Silakan melakukan pembayaran sesuai metode yang dipilih.</p>",
            "status_pembelian" => "Pending",
            "nomor_whatsapp" => $whatsapp,
            "note" =>
              "Silakan melakukan pembayaran sesuai metode yang kamu pilih.",
          ]);
        }
    
        return $this->response->setJSON([
            "success" => true,
            "orderID" => $merchantRef,
        ]);
    } elseif ($selectedPayment == "pakasir") {
      $apiProviderModel = new ApiProviderModel();
      $api = $apiProviderModel->where("kode", "Pk")->first();

      if (!$api || empty($api["api_id"]) || empty($api["api_key"])) {
        return $this->response->setJSON([
          "success" => false,
          "message" => "Konfigurasi Pakasir belum lengkap.",
        ]);
      }

      $project = $api["api_id"];
      $apiKey = $api["api_key"];
      $method = $metodeCode;
      $merchantRef = $orderID;

      $payload = [
        "project" => $project,
        "order_id" => $merchantRef,
        "amount" => (int) $hargaJual,
        "api_key" => $apiKey,
      ];

      $ch = curl_init("https://app.pakasir.com/api/transactioncreate/" . rawurlencode($method));
      curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_POSTFIELDS => json_encode($payload),
      ]);

      $response = curl_exec($ch);
      $error = curl_error($ch);
      curl_close($ch);

      if ($error) {
        return $this->response->setJSON([
          "success" => false,
          "message" => "CURL Error: $error",
        ]);
      }

      $responseData = json_decode($response, true);

      if (!isset($responseData["payment"])) {
        return $this->response->setJSON([
          "success" => false,
          "message" => $responseData["message"] ?? "Gagal membuat transaksi Pakasir.",
          "debug" => $responseData,
        ]);
      }

      $paymentData = $responseData["payment"];
      $totalBayar = (int) ($paymentData["total_payment"] ?? $hargaJual);
      $fee = (int) ($paymentData["fee"] ?? max(0, $totalBayar - $hargaJual));
      $kodePembayaran = $paymentData["payment_number"] ?? ($paymentData["payment_url"] ?? "");
      $expiredAt = !empty($paymentData["expired_at"]) ? strtotime($paymentData["expired_at"]) : false;
      $batas_pembayaran = $expiredAt ? date("Y-m-d H:i:s", $expiredAt) : date("Y-m-d H:i:s", time() + 30 * 60);

      $caraBayar = "<p>Silakan melakukan pembayaran sesuai nominal dan metode Pakasir yang dipilih.</p>";

      if ($uid === "joki" && !empty($emailJoki)) {
        $this->jokiModel->insert([
          "user_id" => $user["id"] ?? "Tidak Login",
          "order_id" => $merchantRef,
          "games" => $games,
          "produk" => $produkDisplayName,
          "kode_produk" => $produk["kode_produk"],
          "email_joki" => $emailJoki,
          "password_joki" => $passwordJoki,
          "login_joki" => $loginJoki,
          "request_joki" => $requestJoki,
          "harga_provider" => $produk["harga_provider"],
          "harga_jual" => $hargaJual,
          "keuntungan" => $keuntungan,
          "fee" => $fee,
          "total_pembayaran" => $totalBayar,
          "provider" => $provider,
          "metode_pembayaran" => $metodeName,
          "metode_kode" => $method,
          "kode_pembayaran" => $kodePembayaran,
          "status_pembayaran" => "Unpaid",
          "batas_pembayaran" => $batas_pembayaran,
          "cara_bayar" => $caraBayar,
          "status_pembelian" => "Pending",
          "nomor_whatsapp" => $whatsapp,
          "note" => "Silakan melakukan pembayaran sesuai metode yang dipilih.",
        ]);
      } else {
        $this->pembelianModel->insert([
          "user_id" => $user["id"] ?? "Tidak Login",
          "order_id" => $merchantRef,
          "games" => $games,
          "produk" => $produkDisplayName,
          "kode_produk" => $produk["kode_produk"],
          "uid" => $uid,
          "server" => $server,
          "nama_target" => $username,
          "harga_provider" => $produk["harga_provider"],
          "harga_jual" => $hargaJual,
          "keuntungan" => $keuntungan,
          "fee" => $fee,
          "total_pembayaran" => $totalBayar,
          "provider" => $provider,
          "metode_pembayaran" => $metodeName,
          "metode_kode" => $method,
          "kode_pembayaran" => $kodePembayaran,
          "status_pembayaran" => "Unpaid",
          "batas_pembayaran" => $batas_pembayaran,
          "cara_bayar" => $caraBayar,
          "status_pembelian" => "Pending",
          "nomor_whatsapp" => $whatsapp,
          "note" => "Silakan melakukan pembayaran sesuai metode yang kamu pilih.",
        ]);
      }

      $hargaProduk = number_format($hargaJual, 0, ",", ".");
      $whatsappMessage = "*{$settings["web_title"]}*\n\n";
      $whatsappMessage .= "*Detail Pesanan*\n";
      $whatsappMessage .= "---------------------------\n";
      $whatsappMessage .= "*Invoice*: {$merchantRef}\n";
      $whatsappMessage .= "*Produk*: {$produk["nama"]}\n";
      $whatsappMessage .= "*Harga*: Rp {$hargaProduk}\n";
      $whatsappMessage .= "*Status*: Menunggu Pembayaran\n";
      $whatsappMessage .= "---------------------------\n\n";
      $whatsappMessage .= "*Data Tujuan*\n";
      $whatsappMessage .= "---------------------------\n";
      $whatsappMessage .= "*ID*: {$uid}\n";
      if ($server !== "NoServer") {
        $whatsappMessage .= "*Server*: {$server}\n";
      }
      if ($username !== "Off") {
        $whatsappMessage .= "*Nickname*: {$username}\n";
      }
      $whatsappMessage .= "---------------------------\n\n";
      $whatsappMessage .= "Harap lakukan pembayaran agar pesanan kamu dapat diproses.\n\n";
      $whatsappMessage .= "*Lihat Invoice:* " . base_url("id-id/invoices/" . $merchantRef) . "\n\n";
      $whatsappMessage .= "*Terima kasih!*";

      $this->sendUserWhatsappMessage($whatsapp, $whatsappMessage);

      return $this->response->setJSON([
        "success" => true,
        "orderID" => $merchantRef,
      ]);
    } else {
      $apiProviderModel = new ApiProviderModel();
      $api = $apiProviderModel->where("kode", "Sr")->first();

      $api_id = $api["api_id"];
      $apikey = $api["api_key"];
      $data_method = $metodeCode;
      $merchant_ref = $orderID;

      $signature = hash_hmac(
        "sha256",
        $api_id . $data_method . $merchant_ref . $hargaJual,
        $apikey
      );

      $dataPOST = [
        "api_id" => $api_id,
        "method" => $data_method,
        "phone" => !empty($whatsapp) ? $whatsapp : $user["whatsapp"],
        "amount" => $hargaJual,
        "merchant_fee" => "2",
        "merchant_ref" => $merchant_ref,
        "expired" => "1",
        "produk" => [$produkDisplayName],
        "qty" => [(string) $orderQuantity],
        "harga" => [$hargaSatuanJual],
        "size" => ["Uid:" . $uid . " | Server " . $server . " "],
        "note" => ["Username : " . $username ?? "Achill" . ""],
        "callback_url" => base_url("callback-sakurupiah"),
        "return_url" => base_url("id-id/invoices/") . $merchant_ref,
        "signature" => $signature,
      ];

      $curl = curl_init();

      curl_setopt_array($curl, [
        CURLOPT_URL => "https://sakurupiah.id/api/create.php",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => http_build_query($dataPOST),
        CURLOPT_HTTPHEADER => ["Authorization: Bearer " . $apikey],
      ]);

      $response = curl_exec($curl);

      curl_close($curl);

      $responseData = json_decode($response, true);

      if (json_last_error() !== JSON_ERROR_NONE) {
        return $this->response->setJSON([
          "success" => false,
          "message" => "Format JSON API tidak valid",
        ]);
      }

      $status = (int) ($responseData["status"] ?? 0);
      if ($status === 400) {
        return $this->response->setJSON([
          "success" => false,
          "message" => $responseData["message"] ?? "Error 400 dari gateway",
        ]);
      }

      if ($status === 200 && isset($responseData["data"])) {
        $dataItem = $responseData["data"][0];

        $batas_pembayaran_creat = new \DateTime();
        $batas_pembayaran_creat->modify("+30 minutes");
        $batas_pembayaran = $batas_pembayaran_creat->format("Y-m-d H:i:s");
        $postFee = $dataItem["total"] - $dataItem["amount_merchant"];

        if ($uid === "joki" && !empty($emailJoki)) {
          $this->jokiModel->insert([
            "user_id" => $user["id"] ?? "Tidak Login",
            "order_id" => $merchant_ref,
            "games" => $games,
            "produk" => $produkDisplayName,
            "kode_produk" => $produk["kode_produk"],
            "email_joki" => $emailJoki,
            "password_joki" => $passwordJoki,
            "login_joki" => $loginJoki,
            "request_joki" => $requestJoki,
            "harga_provider" => $produk["harga_provider"],
            "harga_jual" => $hargaJual,
            "keuntungan" => $keuntungan,
            "fee" => round($postFee),
            "total_pembayaran" => round($dataItem["total"]),
            "provider" => $provider,
            "metode_pembayaran" => $metodeName,
            "metode_kode" => $metodeCode,
            "kode_pembayaran" => !empty($dataItem["qr"])
              ? $dataItem["qr"]
              : (!empty($dataItem["payment_no"])
                ? $dataItem["payment_no"]
                : $dataItem["checkout_url"]),
            "status_pembayaran" => "Unpaid",
            "batas_pembayaran" => $batas_pembayaran,
            "cara_bayar" =>
              "<p>Silakan melakukan pembayaran sesuai metode yang dipilih.</p>",
            "status_pembelian" => "Pending",
            "nomor_whatsapp" => $whatsapp,
            "note" =>
              "Silakan melakukan pembayaran sesuai metode yang dipilih.",
          ]);
        } else {
          $this->pembelianModel->insert([
            "user_id" => $user["id"] ?? "Tidak Login",
            "order_id" => $merchant_ref,
            "games" => $games,
            "produk" => $produkDisplayName,
            "kode_produk" => $produk["kode_produk"],
            "uid" => $uid,
            "server" => $server,
            "nama_target" => $username,
            "harga_provider" => $produk["harga_provider"],
            "harga_jual" => $hargaJual,
            "keuntungan" => $keuntungan,
            "fee" => round($postFee),
            "total_pembayaran" => round($dataItem["total"]),
            "provider" => $provider,
            "metode_pembayaran" => $metodeName,
            "metode_kode" => $metodeCode,
            "kode_pembayaran" => !empty($dataItem["qr"])
              ? $dataItem["qr"]
              : (!empty($dataItem["payment_no"])
                ? $dataItem["payment_no"]
                : $dataItem["checkout_url"]),
            "status_pembayaran" => "Unpaid",
            "batas_pembayaran" => $batas_pembayaran,
            "cara_bayar" =>
              "<p>Silakan melakukan pembayaran sesuai metode yang dipilih.</p>",
            "status_pembelian" => "Pending",
            "nomor_whatsapp" => $whatsapp,
            "note" =>
              "Silakan melakukan pembayaran sesuai metode yang kamu pilih.",
          ]);
        }

        $hargaProduk = number_format($hargaJual, 0, ",", ".");
        $whatsappMessage = "*{$settings["web_title"]}*\n\n";
        $whatsappMessage .= "*Detail Pesanan*\n";
        $whatsappMessage .= "---------------------------\n";
        $whatsappMessage .= "*Invoice*: {$merchant_ref}\n";
        $whatsappMessage .= "*Produk*: {$produk["nama"]}\n";
        $whatsappMessage .= "*Harga*: Rp {$hargaProduk}\n";
        $whatsappMessage .= "*Status*: Menunggu Pembayaran\n";
        $whatsappMessage .= "---------------------------\n\n";
        $whatsappMessage .= "*Data Tujuan*\n";
        $whatsappMessage .= "---------------------------\n";
        $whatsappMessage .= "*ID*: {$uid}\n";
        if ($server !== "NoServer") {
          $whatsappMessage .= "*Server*: {$server}\n";
        }
        if ($username !== "Off") {
          $whatsappMessage .= "*Nickname*: {$username}\n";
        }
        $whatsappMessage .= "---------------------------\n\n";
        $whatsappMessage .=
          "Harap lakukan pembayaran agar pesanan kamu dapat diproses.\n\n";
        $whatsappMessage .=
          "*Lihat Invoice:* " .
          base_url("id-id/invoices/" . $merchant_ref) .
          "\n\n";
        $whatsappMessage .= "*Terima kasih!*";

        $this->sendUserWhatsappMessage($whatsapp, $whatsappMessage);

        if (isset($responseData["data"])) {
          return $this->response->setJSON([
            "success" => true,
            "orderID" => $merchant_ref,
          ]);
        } else {
          return $this->response->setJSON([
            "success" => false,
            "message" => "Error: Data pembayaran tidak valid.",
          ]);
        }
      } else {
        return $this->response->setJSON([
          "success" => false,
          "message" =>
            $responseData["message"] ?? "Tidak ada data pembayaran yang valid!",
        ]);
      }
    }
  }

  public function simpanPromo()
  {
    $kode = $this->request->getPost("kode");
    $idGame = $this->request->getPost("id_game");
    $nominal = $this->request->getPost("nominal");

    $voucherModel = new VoucherModel();
    $voucher = $voucherModel->where("kode", $kode)->first();

    if ($voucher["stok"] <= 0) {
      return $this->response->setJSON([
        "status" => false,
        "msg" => "Voucher sudah habis digunakan.",
        "animateGif" =>
          "https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie",
      ]);
    }

    $promoModel = new PenggunaanVoucherModel();
    $promoModel->insert([
      "kode" => $kode,
      "id_game" => $idGame,
      "digunakan_pada" => date("Y-m-d H:i:s"),
    ]);

    $stokBaru = $voucher["stok"] - 1;

    $dataUpdate = [
      "stok" => $stokBaru,
      "purchase" => $voucher["purchase"] + 1,
    ];

    if ($stokBaru <= 0) {
      $dataUpdate["status"] = "habis";
    }

    $voucherModel->update($voucher["id"], $dataUpdate);

    return $this->response->setJSON(["status" => true]);
  }

  private function sendUserWhatsappMessage($whatsapp, $whatsappMessage)
  {
    $apiProviderModel = new ApiProviderModel();
    $api = $apiProviderModel->where("kode", "Ft")->first();

    $whatsapp = preg_replace("/^0/", "62", $whatsapp);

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
      CURLOPT_HTTPHEADER => array('Authorization: ' . $api['api_key']),
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    return $response;
  }
}
