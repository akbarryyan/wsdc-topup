<?php

namespace App\Controllers\Sistem;

use App\Models\ApiProviderModel;
use App\Models\ProdukModel;
use App\Models\GamesModel;
use App\Models\PembelianModel;
use App\Models\UserModel;

use CodeIgniter\API\ResponseTrait;

use CodeIgniter\Controller;
use App\Controllers\BaseController;

class Sistem extends BaseController
{
    use ResponseTrait;

    private const DIGIFLAZZ_PRICELIST_COOLDOWN = 21600;

    protected array $whitelistIPVip = [
        '178.248.73.218'
    ];

    public function getProdukVip()
{
    $apiProviderModel = new ApiProviderModel();
    $api = $apiProviderModel->where("kode", "Vip")->first();

    if (!$api) {
        session()->setFlashdata("error", "API Provider VIP tidak ditemukan.");
        return redirect()->to("id-id/admin/dashboard/api-provider");
    }

    $apiId  = trim($api["api_id"]);
    $apiKey = trim($api["api_key"]);
    $sign   = md5($apiId . $apiKey);

    $postData = [
        "key"  => $apiKey,
        "sign" => $sign,
        "type" => "services",
    ];

    $ch = curl_init("https://vip-reseller.co.id/api/game-feature");

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($postData),
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
    ]);

    $result = curl_exec($ch);

    if ($result === false) {
        session()->setFlashdata("error", "CURL Error: " . curl_error($ch));
        return redirect()->to("id-id/admin/dashboard/api-provider");
    }

    $ch = null;

    $response = json_decode($result, true);

    if (!isset($response["data"]) || !is_array($response["data"])) {
        session()->setFlashdata("error", "Gagal mendapatkan data dari VIP.");
        return redirect()->to("id-id/admin/dashboard/api-provider");
    }

    $produkModel = new ProdukModel();
    $gamesModel  = new GamesModel();

    $games = $gamesModel->findAll();

    $brandDbList = [];
    foreach ($games as $game) {
        $brandDbList[] = trim($game["brand"]);
    }

    $grouped = [];

    foreach ($response["data"] as $produk) {

        if (!isset($produk["game"], $produk["code"], $produk["price"]["basic"])) {
            continue;
        }

        if (strtolower(trim($produk["status"] ?? "")) !== "available") {
            continue;
        }

        $brandApi = trim($produk["game"]);

        if (!in_array($brandApi, $brandDbList, true)) {
            continue;
        }

        $namaProduk = trim($produk["name"]);
        $hargaBasic = $produk["price"]["basic"];

        $cleanName = str_replace('.', '', $namaProduk);
        preg_match('/\d+/', $cleanName, $match);
        $nominal = $match[0] ?? $namaProduk;

        $key = $brandApi . '|' . $nominal;

        if (!isset($grouped[$key])) {
            $grouped[$key] = $produk;
        } else {
            if ($hargaBasic < $grouped[$key]["price"]["basic"]) {
                $grouped[$key] = $produk;
            }
        }
    }

    $produkModel
        ->where("provider", "Vip")
        ->set(["status" => "nonaktif"])
        ->update();

    $inserted = 0;
    $updated  = 0;

    foreach ($grouped as $produk) {

        $brandApi      = trim($produk["game"]);
        $namaProduk    = trim($produk["name"]);
        $hargaProvider = $produk["price"]["basic"];

        $profit         = ($hargaProvider * $api["profit"]) / 100;
        $profitBasic    = ($hargaProvider * $api["profit_basic"]) / 100;
        $profitGold     = ($hargaProvider * $api["profit_gold"]) / 100;
        $profitPlatinum = ($hargaProvider * $api["profit_platinum"]) / 100;

        $insertData = [
            "nama"                 => $namaProduk,
            "brand"                => $brandApi,
            "harga_provider"       => $hargaProvider,
            "harga_jual"           => $hargaProvider + $profit,
            "harga_basic"          => $hargaProvider + $profitBasic,
            "harga_gold"           => $hargaProvider + $profitGold,
            "harga_platinum"       => $hargaProvider + $profitPlatinum,
            "keuntungan"           => $profit,
            "keuntungan_basic"     => $profitBasic,
            "keuntungan_gold"      => $profitGold,
            "keuntungan_platinum"  => $profitPlatinum,
            "kode_produk"          => $produk["code"],
            "status"               => "aktif",
            "provider"             => "Vip",
            "tipe"                 => "Instant"
        ];

        $existing = $produkModel
            ->where("kode_produk", $produk["code"])
            ->first();

        if ($existing) {
            $produkModel->update($existing["id"], $insertData);
            $updated++;
        } else {
            $produkModel->insert($insertData);
            $inserted++;
        }
    }

    session()->setFlashdata(
        "success",
        "Sinkron VIP selesai. Insert: {$inserted}, Update: {$updated}"
    );

    return redirect()->to("id-id/admin/dashboard/api-provider");
}
    
    public function cronVip()
{
    $apiProviderModel = new ApiProviderModel();
    $produkModel      = new ProdukModel();
    $gamesModel       = new GamesModel();

    $api = $apiProviderModel->where("kode", "Vip")->first();
    if (!$api) {
        echo "API tidak ditemukan";
        return;
    }

    $apiId  = trim($api["api_id"]);
    $apiKey = trim($api["api_key"]);
    $sign   = md5($apiId . $apiKey);

    $postData = [
        "key"  => $apiKey,
        "sign" => $sign,
        "type" => "services",
    ];

    $ch = curl_init("https://vip-reseller.co.id/api/game-feature");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($postData),
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT        => 60,
    ]);

    $result = curl_exec($ch);
    $ch = null;

    if (!$result) {
        echo "CURL ERROR";
        return;
    }

    $response = json_decode($result, true);
    if (!isset($response["data"]) || !is_array($response["data"])) {
        echo "Response tidak valid";
        return;
    }

    $games = $gamesModel->findAll();
    $brandDbList = [];

    foreach ($games as $game) {
        $brandDbList[] = trim($game["brand"]);
    }

    $grouped = [];

    foreach ($response["data"] as $produk) {

        if (!isset($produk["game"], $produk["code"], $produk["price"]["basic"])) continue;
        if (strtolower(trim($produk["status"] ?? "")) !== "available") continue;

        $brandApi = trim($produk["game"]);
        if (!in_array($brandApi, $brandDbList, true)) continue;

        $namaProduk = trim($produk["name"]);
        $hargaBasic = $produk["price"]["basic"];

        $cleanName = str_replace('.', '', $namaProduk);
        preg_match('/\d+/', $cleanName, $match);
        $nominal = $match[0] ?? $namaProduk;

        $key = $brandApi . '|' . $nominal;

        if (!isset($grouped[$key])) {
            $grouped[$key] = $produk;
        } else {
            if ($hargaBasic < $grouped[$key]["price"]["basic"]) {
                $grouped[$key] = $produk;
            }
        }
    }

    $vipCodes = [];
    $insert = 0;
    $update = 0;
    $delete = 0;

    foreach ($grouped as $produk) {

        $vipCodes[] = $produk["code"];

        $brandApi      = trim($produk["game"]);
        $namaProduk    = trim($produk["name"]);
        $hargaProvider = $produk["price"]["basic"];

        $profit         = ($hargaProvider * $api["profit"]) / 100;
        $profitBasic    = ($hargaProvider * $api["profit_basic"]) / 100;
        $profitGold     = ($hargaProvider * $api["profit_gold"]) / 100;
        $profitPlatinum = ($hargaProvider * $api["profit_platinum"]) / 100;

        $existing = $produkModel
            ->where("kode_produk", $produk["code"])
            ->first();

        if ($existing) {

            $produkModel->update($existing["id"], [
                "harga_provider"       => $hargaProvider,
                "harga_jual"           => $hargaProvider + $profit,
                "harga_basic"          => $hargaProvider + $profitBasic,
                "harga_gold"           => $hargaProvider + $profitGold,
                "harga_platinum"       => $hargaProvider + $profitPlatinum,
                "status"               => "aktif"
            ]);

            $update++;

        } else {

            $produkModel->insert([
                "nama"                 => $namaProduk,
                "brand"                => $brandApi,
                "kode_produk"          => $produk["code"],
                "provider"             => "Vip",
                "harga_provider"       => $hargaProvider,
                "harga_jual"           => $hargaProvider + $profit,
                "harga_basic"          => $hargaProvider + $profitBasic,
                "harga_gold"           => $hargaProvider + $profitGold,
                "harga_platinum"       => $hargaProvider + $profitPlatinum,
                "keuntungan"           => $profit,
                "keuntungan_basic"     => $profitBasic,
                "keuntungan_gold"      => $profitGold,
                "keuntungan_platinum"  => $profitPlatinum,
                "status"               => "aktif",
                "tipe"                 => "Instant"
            ]);

            $insert++;
        }
    }

    if (!empty($vipCodes)) {

        $toDelete = $produkModel
            ->where("provider", "Vip")
            ->whereNotIn("kode_produk", $vipCodes)
            ->findAll();

        foreach ($toDelete as $row) {
            $produkModel->delete($row["id"]);
            $delete++;
        }
    }

    echo "CRON VIP SUCCESS<br>";
    echo "Insert: $insert<br>";
    echo "Update: $update<br>";
    echo "Delete: $delete<br>";
}
    
    public function callbackVip()
    {
        $clientIP = $this->request->getIPAddress();
        if (!in_array($clientIP, $this->whitelistIPVip)) {
            return $this->failForbidden('IP not allowed');
        }

        $apiProviderModel = new ApiProviderModel();
        $api = $apiProviderModel->where('kode', 'Vip')->first();

        if (!$api) {
            return $this->fail('API Provider tidak ditemukan', 400);
        }

        $signature = $this->request->getHeaderLine('X-Client-Signature');
        $expectedSignature = md5($api['api_id'] . $api['api_key']);

        if ($signature !== $expectedSignature) {
            return $this->failUnauthorized('Invalid signature');
        }

        $payload = json_decode($this->request->getBody(), true);
        if (!isset($payload['data'])) {
            return $this->fail('Invalid payload', 400);
        }

        $data = $payload['data'];

        $trxid  = $data['trxid'] ?? null;
        $status = $data['status'] ?? null;
        $note   = $data['note'] ?? '';
        $price  = $data['price'] ?? 0;

        if (!$trxid || !$status) {
            return $this->fail('Data tidak lengkap', 400);
        }

        $pembelianModel = new PembelianModel();
        $invoice = $pembelianModel->where('trx_id', $trxid)->first();

        if (!$invoice) {
            return $this->fail('Invoice tidak ditemukan', 404);
        }

        $mapStatus = [
            'success'    => 'Sukses',
            'processing' => 'Proses',
            'waiting'    => 'Proses',
            'error'      => 'Gagal',
        ];

        $statusPembelian = $mapStatus[$status] ?? $status;

        if ($invoice['status_pembelian'] === $statusPembelian) {
            return $this->respond([
                'success' => true,
                'message' => 'Status sudah terupdate'
            ]);
        }

        $pembelianModel->update($invoice['id'], [
            'status_pembelian' => $statusPembelian,
            'note'             => $note,
        ]);

        $settings = $this->getSettingsData();

        $harga = number_format($invoice['total_pembayaran'], 0, ',', '.');

        $waUser  = "*{$settings['web_title']}*\n\n";
        $waUser .= "*Invoice*: {$invoice['order_id']}\n";
        $waUser .= "*Produk*: {$invoice['produk']}\n";
        $waUser .= "*Harga*: Rp {$harga}\n";
        $waUser .= "*Status*: {$statusPembelian}\n\n";
        $waUser .= "*Lihat Pesanan*\n" . base_url("id-id/invoices/{$invoice['order_id']}");

        $this->sendUserWhatsappMessage(
            $invoice['nomor_whatsapp'],
            $waUser
        );
        
        $waAdmin  = "*Admin {$settings['web_title']}*\n\n";
        $waAdmin .= "*Invoice*: {$invoice['order_id']}\n";
        $waAdmin .= "*Produk*: {$invoice['produk']}\n";
        $waAdmin .= "*Harga*: Rp {$harga}\n";
        $waAdmin .= "*Status*: {$statusPembelian}\n\n";
        $waAdmin .= "*Lihat Pesanan*\n" . base_url("id-id/invoices/{$invoice['order_id']}");

        $this->sendAdminWhatsappMessage(
            $settings['whatsapp_admin'],
            $waAdmin
        );

        return $this->respond([
            'success' => true,
            'message' => 'Webhook processed',
            'trxid'   => $trxid
        ]);
    }

    public function getProdukDf()
{
    if (!$this->isAdminSession()) {
        return redirect()->to("/");
    }

    $cooldown = $this->getDigiflazzPricelistCooldownMessage();
    if ($cooldown !== null) {
        session()->setFlashdata("info", $cooldown);
        return redirect()->to("id-id/admin/dashboard/api-provider");
    }

    $apiProviderModel = new ApiProviderModel();
    $api = $apiProviderModel->where("kode", "DF")->first();

    if (!$api) {
        session()->setFlashdata("error", "API Provider Digiflazz tidak ditemukan.");
        return redirect()->to("id-id/admin/dashboard/api-provider");
    }

    $this->markDigiflazzPricelistSynced();

    $username = $api["api_id"];
    $apiKey   = $api["api_key"];

    $sign = md5($username . $apiKey . "pricelist");
    $url  = "https://api.digiflazz.com/v1/price-list";

    $requestData = [
        "cmd"      => "prepaid",
        "username" => $username,
        "sign"     => $sign,
    ];

    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($requestData),
        CURLOPT_HTTPHEADER     => ["Content-Type: application/json"],
    ]);

    $response = curl_exec($curl);
    $curl = null;

    $data = json_decode($response, true);

    if (!isset($data["data"])) {
        session()->setFlashdata("error", "Gagal mendapatkan data dari Digiflazz.");
        return redirect()->to("id-id/admin/dashboard/api-provider");
    }

    if (isset($data["data"]["rc"]) && $data["data"]["rc"] !== "00") {
        session()->setFlashdata("error", $data["data"]["message"]);
        return redirect()->to("id-id/admin/dashboard/api-provider");
    }

    $produkModel = new ProdukModel();
    $gamesModel  = new GamesModel();

    $games = $gamesModel->findAll();

    $gameMap = [];

    foreach ($games as $game) {

        $brandDb = strtolower(trim($game["brand"]));
        $typeDb  = trim($game["game_type"]);

        if ($typeDb === "" || $typeDb === null) {
            $gameMap[$brandDb] = [];
            continue;
        }

        $typesDb = array_map(
            "trim",
            explode(",", strtolower($typeDb))
        );

        if (!isset($gameMap[$brandDb])) {
            $gameMap[$brandDb] = [];
        }

        $gameMap[$brandDb] = array_merge($gameMap[$brandDb], $typesDb);
        $gameMap[$brandDb] = array_unique($gameMap[$brandDb]);
    }

    $validSkuList = [];

    foreach ($data["data"] as $service) {

        if (!is_array($service)) {
            continue;
        }

        if (!isset($service["brand"], $service["type"], $service["buyer_sku_code"])) {
            continue;
        }

        $brandApi = strtolower(trim($service["brand"]));
        $typeApi  = strtolower(trim($service["type"]));

        if (!isset($gameMap[$brandApi])) {
            continue;
        }

        $allowedTypes = $gameMap[$brandApi];

        if (!empty($allowedTypes)) {
            if (!in_array($typeApi, $allowedTypes)) {
                continue;
            }
        }

        $namaProduk = $service["product_name"];

if ($brandApi === "mobile legends") {

    $namaProduk = preg_replace('/^(mobilelegend\s*-\s*|mobile legends\s*)/i', '', $namaProduk);

    if ($typeApi === "umum") {
        if (stripos($namaProduk, "(indonesia)") === false) {
            $namaProduk .= " (Indonesia)";
        }
    }
}

        if ($brandApi === "free fire") {

    if ($typeApi === "umum" || $typeApi === "membership") {
        $namaProduk = preg_replace('/^free fire\s*/i', '', $namaProduk);
    }

    if ($typeApi === "umum") {
        if (stripos($namaProduk, "(indonesia)") === false) {
            $namaProduk .= " (Indonesia)";
        }
    }

    if ($typeApi === "malaysia") {
        // Hapus "Free Fire Malaysia" di depan
        $namaProduk = preg_replace('/^free fire malaysia\s*/i', '', $namaProduk);

        // Tambahkan (Malaysia) di belakang
        if (stripos($namaProduk, "(malaysia)") === false) {
            $namaProduk .= " (Malaysia)";
        }
    }
}
      
        if ($brandApi === "genshin impact") {

    $namaProduk = preg_replace('/^genshin impact\s*/i', '', $namaProduk);

}

        if ($brandApi === "honor of kings") {

            $namaProduk = preg_replace('/^honor of kings\s*/i', '', $namaProduk);

            if (stripos($namaProduk, "(indonesia)") === false) {
                $namaProduk .= " (Indonesia)";
            }
        }
        
        if ($brandApi === "arena of valor") {

    $namaProduk = preg_replace('/^aov\s*/i', '', $namaProduk);

    if (stripos($namaProduk, "(indonesia)") === false) {
        $namaProduk .= " (Indonesia)";
    }
}
        
        if ($brandApi === "pubg mobile") {

    $namaProduk = preg_replace('/^pubg mobile\s*/i', '', $namaProduk);

    if (stripos($namaProduk, "UC") !== false) {
        $namaProduk = preg_replace('/\s*uc$/i', '', $namaProduk);
    }

    $namaProduk = trim($namaProduk) . " Unknown Cash";
}

        if ($brandApi === "super sus") {

            $namaProduk = preg_replace('/^super\s*sus\s*/i', '', $namaProduk);

            if (stripos($namaProduk, "(indonesia)") === false) {
                $namaProduk .= " (Indonesia)";
            }
        }

        if ($brandApi === "arena breakout") {

            $namaProduk = preg_replace('/^arena breakout\s*/i', '', $namaProduk);

            if (stripos($namaProduk, "(indonesia)") === false) {
                $namaProduk .= " (Indonesia)";
            }
        }
        
        if ($brandApi === "call of duty mobile") {

            $namaProduk = preg_replace('/^call of duty mobile\s*/i', '', $namaProduk);

            if (stripos($namaProduk, "(indonesia)") === false) {
                $namaProduk .= " (Indonesia)";
            }
        }
        
        if ($brandApi === "valorant") {

            $namaProduk = preg_replace('/^valorant\s*/i', '', $namaProduk);

            if (stripos($namaProduk, "(indonesia)") === false) {
                $namaProduk .= " (Indonesia)";
            }
        }
        
        if ($brandApi === "fc mobile") {

            $namaProduk = preg_replace('/^fc mobile\s*/i', '', $namaProduk);

            if (stripos($namaProduk, "(indonesia)") === false) {
                $namaProduk .= " (Indonesia)";
            }
        }
        
        if ($brandApi === "blood strike") {

    $namaProduk = preg_replace('/^blood strike\s*-?\s*/i', '', $namaProduk);

    if (stripos($namaProduk, "(indonesia)") === false) {
        $namaProduk .= " (Indonesia)";
    }
}

        if ($brandApi === "magic chess") {

    if (!in_array($typeApi, ["umum", "membership", "malaysia"])) {
        continue;
    }

    if ($typeApi === "malaysia") {
        // Hapus hanya tulisan "magic chess" di depan
        $namaProduk = preg_replace('/^magic chess\s*/i', '', $namaProduk);
    } else {
        // Untuk tipe lain tetap seperti sebelumnya
        $namaProduk = preg_replace('/^magic chess go go\s*/i', '', $namaProduk);

        if (stripos($namaProduk, "(indonesia)") === false) {
            $namaProduk .= " (Indonesia)";
        }
    }
}

        $kodeProduk = $service["buyer_sku_code"];
        $validSkuList[] = $kodeProduk;

        $profit         = ($service["price"] * $api["profit"]) / 100;
        $profitBasic    = ($service["price"] * $api["profit_basic"]) / 100;
        $profitGold     = ($service["price"] * $api["profit_gold"]) / 100;
        $profitPlatinum = ($service["price"] * $api["profit_platinum"]) / 100;

        $insertData = [
            "nama"            => $namaProduk,
            "brand"           => $service["brand"],
            "game_type"       => $service["type"],
            "kategori"        => $service["category"],
            "harga_provider"  => $service["price"],
            "harga_jual"      => $service["price"] + $profit,
            "harga_basic"     => $service["price"] + $profitBasic,
            "harga_gold"      => $service["price"] + $profitGold,
            "harga_platinum"  => $service["price"] + $profitPlatinum,
            "keuntungan"      => $profit,
            "keuntungan_basic"=> $profitBasic,
            "keuntungan_gold" => $profitGold,
            "keuntungan_platinum" => $profitPlatinum,
            "kode_produk"     => $kodeProduk,
            "status"          => $service["seller_product_status"] ? "aktif" : "tidak aktif",
            "provider"        => "DF",
        ];

        $existingData = $produkModel
            ->where("kode_produk", $kodeProduk)
            ->where("provider", "DF")
            ->first();

        if ($existingData) {
            $produkModel->update($existingData["id"], $insertData);
        } else {
            $produkModel->insert($insertData);
        }
    }

    $produkList = $produkModel
        ->where("provider", "DF")
        ->findAll();

    foreach ($produkList as $produk) {

        $brandDb = strtolower(trim($produk["brand"]));
        $typeDb  = strtolower(trim($produk["game_type"]));

        if (!isset($gameMap[$brandDb])) {
            $produkModel->delete($produk["id"]);
            continue;
        }

        $allowedTypes = $gameMap[$brandDb];

        if (!empty($allowedTypes) && !in_array($typeDb, $allowedTypes)) {
            $produkModel->delete($produk["id"]);
            continue;
        }

        if (!in_array($produk["kode_produk"], $validSkuList)) {
            $produkModel->delete($produk["id"]);
        }
    }

    session()->setFlashdata(
        "success",
        "Produk Digiflazz berhasil disinkronkan."
    );

    $this->markDigiflazzPricelistSynced();

    return redirect()->to("id-id/admin/dashboard/api-provider");
}

   public function crondigi()
{
    $cooldown = $this->getDigiflazzPricelistCooldownMessage();
    if ($cooldown !== null) {
        return $cooldown;
    }

    $apiProviderModel = new ApiProviderModel();
    $api = $apiProviderModel->where("kode", "DF")->first();

    if (!$api) {
        return "API Digiflazz tidak ditemukan";
    }

    $this->markDigiflazzPricelistSynced();

    $username = $api["api_id"];
    $apiKey   = $api["api_key"];

    $sign = md5($username . $apiKey . "pricelist");

    $requestData = [
        "cmd"      => "prepaid",
        "username" => $username,
        "sign"     => $sign,
    ];

    $ch = curl_init("https://api.digiflazz.com/v1/price-list");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($requestData),
        CURLOPT_HTTPHEADER     => ["Content-Type: application/json"],
        CURLOPT_TIMEOUT        => 60
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        $error = curl_error($ch);
        $ch = null;
        return "Curl Error: " . $error;
    }

    $ch = null;

    $result = json_decode($response, true);

    if (!isset($result["data"]) || !is_array($result["data"])) {
        return "Gagal ambil data Digiflazz";
    }

    $produkModel = new ProdukModel();
    $gamesModel  = new GamesModel();

    $games = $gamesModel->findAll();

    $gameMap = [];

    foreach ($games as $game) {

        $brandDb = strtolower(trim($game["brand"]));
        $typeDb  = trim($game["game_type"]);

        if ($typeDb === "" || $typeDb === null) {
            $gameMap[$brandDb] = [];
            continue;
        }

        $typesDb = array_map(
            "trim",
            explode(",", strtolower($typeDb))
        );

        if (!isset($gameMap[$brandDb])) {
            $gameMap[$brandDb] = [];
        }

        $gameMap[$brandDb] = array_merge($gameMap[$brandDb], $typesDb);
        $gameMap[$brandDb] = array_unique($gameMap[$brandDb]);
    }

    $validSkuList = [];

    foreach ($result["data"] as $service) {

        if (!isset($service["buyer_sku_code"], $service["brand"], $service["type"])) {
            continue;
        }

        $brandApi = strtolower(trim($service["brand"]));
        $typeApi  = strtolower(trim($service["type"]));

        if (!isset($gameMap[$brandApi])) {
            continue;
        }

        $allowedTypes = $gameMap[$brandApi];

        if (!empty($allowedTypes)) {
            if (!in_array($typeApi, $allowedTypes)) {
                continue;
            }
        }

        $kodeProduk = $service["buyer_sku_code"];
        $validSkuList[] = $kodeProduk;

        $profit         = ($service["price"] * $api["profit"]) / 100;
        $profitBasic    = ($service["price"] * $api["profit_basic"]) / 100;
        $profitGold     = ($service["price"] * $api["profit_gold"]) / 100;
        $profitPlatinum = ($service["price"] * $api["profit_platinum"]) / 100;

        $existing = $produkModel
            ->where("kode_produk", $kodeProduk)
            ->where("provider", "DF")
            ->first();

        if ($existing) {

            $updateData = [
                "harga_provider"  => $service["price"],
                "harga_jual"      => $service["price"] + $profit,
                "harga_basic"     => $service["price"] + $profitBasic,
                "harga_gold"      => $service["price"] + $profitGold,
                "harga_platinum"  => $service["price"] + $profitPlatinum,
                "keuntungan"      => $profit,
                "keuntungan_basic"=> $profitBasic,
                "keuntungan_gold" => $profitGold,
                "keuntungan_platinum" => $profitPlatinum,
                "status"          => !empty($service["seller_product_status"]) ? "aktif" : "tidak aktif",
            ];

            $produkModel->update($existing["id"], $updateData);

        } else {

            $insertData = [
                "nama"            => $service["product_name"],
                "brand"           => $service["brand"],
                "game_type"       => $service["type"],
                "kategori"        => $service["category"],
                "harga_provider"  => $service["price"],
                "harga_jual"      => $service["price"] + $profit,
                "harga_basic"     => $service["price"] + $profitBasic,
                "harga_gold"      => $service["price"] + $profitGold,
                "harga_platinum"  => $service["price"] + $profitPlatinum,
                "keuntungan"      => $profit,
                "keuntungan_basic"=> $profitBasic,
                "keuntungan_gold" => $profitGold,
                "keuntungan_platinum" => $profitPlatinum,
                "kode_produk"     => $kodeProduk,
                "status"          => !empty($service["seller_product_status"]) ? "aktif" : "tidak aktif",
                "provider"        => "DF",
            ];

            $produkModel->insert($insertData);
        }
    }

    if (!empty($validSkuList)) {

        $produkList = $produkModel
            ->where("provider", "DF")
            ->findAll();

        foreach ($produkList as $produk) {

            $brandDb = strtolower(trim($produk["brand"]));
            $typeDb  = strtolower(trim($produk["game_type"]));

            if (!isset($gameMap[$brandDb])) {
                $produkModel->delete($produk["id"]);
                continue;
            }

            $allowedTypes = $gameMap[$brandDb];

            if (!empty($allowedTypes) && !in_array($typeDb, $allowedTypes)) {
                $produkModel->delete($produk["id"]);
                continue;
            }

            if (!in_array($produk["kode_produk"], $validSkuList)) {
                $produkModel->delete($produk["id"]);
            }
        }

    }

    $this->markDigiflazzPricelistSynced();

    return "Cron Digiflazz selesai dijalankan";
}

    private function getDigiflazzPricelistCooldownMessage(): ?string
    {
        $lastSync = $this->getLastDigiflazzPricelistSync();
        if ($lastSync === null) {
            return null;
        }

        $remaining = (self::DIGIFLAZZ_PRICELIST_COOLDOWN + $lastSync) - time();
        if ($remaining <= 0) {
            return null;
        }

        $hours = intdiv($remaining, 3600);
        $minutes = (int) ceil(($remaining % 3600) / 60);

        if ($hours > 0) {
            return "Sync pricelist Digiflazz sedang cooldown. Coba lagi sekitar {$hours} jam {$minutes} menit lagi.";
        }

        return "Sync pricelist Digiflazz sedang cooldown. Coba lagi sekitar {$minutes} menit lagi.";
    }

    private function getLastDigiflazzPricelistSync(): ?int
    {
        $path = $this->getDigiflazzPricelistSyncPath();
        if (!is_file($path)) {
            return null;
        }

        $data = json_decode((string) @file_get_contents($path), true);
        $lastSync = (int) ($data['last_sync'] ?? 0);

        return $lastSync > 0 ? $lastSync : null;
    }

    private function markDigiflazzPricelistSynced(): void
    {
        $path = $this->getDigiflazzPricelistSyncPath();
        $directory = dirname($path);

        if (!is_dir($directory)) {
            @mkdir($directory, 0755, true);
        }

        @file_put_contents($path, json_encode([
            'last_sync' => time(),
        ]));
    }

    private function getDigiflazzPricelistSyncPath(): string
    {
        return WRITEPATH . 'cache/digiflazz_pricelist_sync.json';
    }

    private function isAdminSession(): bool
    {
        $session = session();

        return $session->has("isLogin") && $session->get("role") === "admin";
    }

    public function callbackDf()
    {
        $event     = $this->request->getHeaderLine('X-Digiflazz-Event');
        $signature = $this->request->getHeaderLine('X-Hub-Signature');
        $userAgent = $this->request->getHeaderLine('User-Agent');

        $rawBody = $this->request->getBody();

        if (!$rawBody || !$signature) {
            return $this->fail('Invalid webhook payload', 400);
        }

        $apiProviderModel = new ApiProviderModel();
        $api = $apiProviderModel->where('kode', 'DF')->first();

        if (!$api || empty($api['private_key'])) {
            return $this->fail('Secret key tidak ditemukan', 400);
        }

        $secret = $api['private_key'];
        $expectedSignature = 'sha1=' . hash_hmac('sha1', $rawBody, $secret);

        if (!hash_equals($expectedSignature, $signature)) {
            return $this->failUnauthorized('Invalid signature');
        }

        $payload = json_decode($rawBody, true);
        if (!isset($payload['data'])) {
            return $this->fail('Payload tidak valid', 400);
        }

        $data = $payload['data'];

        $refId     = $data['ref_id'] ?? null;
        $statusDf  = $data['status'] ?? null;
        $note      = $data['sn'] ?? ($data['message'] ?? '-');
        $price     = $data['price'] ?? 0;

        if (!$refId || !$statusDf) {
            return $this->fail('Data transaksi tidak lengkap', 400);
        }

        $pembelianModel = new PembelianModel();
        $invoice = $pembelianModel->where('order_id', $refId)->first();

        if (!$invoice) {
            return $this->fail('Invoice tidak ditemukan', 404);
        }

        $mapStatus = [
            'Sukses' => 'Sukses',
            'Gagal'  => 'Gagal',
            'Proses' => 'Proses',
        ];

        $statusPembelian = $mapStatus[$statusDf] ?? 'Proses';

        if ($invoice['status_pembelian'] === $statusPembelian) {
            return $this->respond([
                'success' => true,
                'message' => 'Status sudah terupdate'
            ]);
        }

        $pembelianModel->update($invoice['id'], [
            'status_pembelian' => $statusPembelian,
            'note'             => $note,
        ]);

        if ($statusPembelian !== 'Proses') {
            $settings = $this->getSettingsData();
            $harga = number_format($invoice['total_pembayaran'], 0, ',', '.');

            $waUser  = "*{$settings['web_title']}*\n\n";
            $waUser .= "*Invoice*: {$invoice['order_id']}\n";
            $waUser .= "*Produk*: {$invoice['produk']}\n";
            $waUser .= "*Harga*: Rp {$harga}\n";
            $waUser .= "*Status*: {$statusPembelian}\n\n";
            $waUser .= "*Lihat Pesanan*\n" . base_url("id-id/invoices/{$invoice['order_id']}");

            $this->sendUserWhatsappMessage(
                $invoice['nomor_whatsapp'],
                $waUser
            );

            $waAdmin  = "*Admin {$settings['web_title']}*\n\n";
            $waAdmin .= "*Invoice*: {$invoice['order_id']}\n";
            $waAdmin .= "*Produk*: {$invoice['produk']}\n";
            $waAdmin .= "*Harga*: Rp {$harga}\n";
            $waAdmin .= "*Status*: {$statusPembelian}\n\n";
            $waAdmin .= "*Lihat Pesanan*\n" . base_url("id-id/invoices/{$invoice['order_id']}");

            $this->sendAdminWhatsappMessage(
                $settings['whatsapp_admin'],
                $waAdmin
            );
        }

        return $this->respond([
            'success' => true,
            'event'   => $event,
            'message' => 'Webhook Digiflazz processed'
        ]);
    }
    
    public function cekstatusDf($orderId)
{
    $pembelianModel = new PembelianModel();

    $invoice = $pembelianModel
        ->select('status_pembelian,status_pembayaran')
        ->where('order_id', $orderId)
        ->first();

    if (!$invoice) {
        return $this->response->setJSON([
            "status_pembelian" => "Gagal",
            "status_pembayaran" => "Unpaid"
        ]);
    }

    return $this->response->setJSON([
        "status_pembelian" => $invoice["status_pembelian"],
        "status_pembayaran" => $invoice["status_pembayaran"]
    ]);
}

    public function expirePembayaran()
    {
        $settings = $this->getSettingsData();
        $pembelianModel = new PembelianModel();

        $invoices = $pembelianModel
    ->where('status_pembayaran', 'Unpaid')
    ->where('status_pembelian', 'Pending')
    ->whereNotIn('metode_pembayaran', ['saldo','BGRLCOIN'])
    ->where('batas_pembayaran IS NOT NULL', null, false)
    ->where('batas_pembayaran <', date('Y-m-d H:i:s'))
    ->findAll();

        if (empty($invoices)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Tidak ada invoice expired'
            ]);
        }

        foreach ($invoices as $invoice) {
            $expiredAt = date(
                'd-m-Y H:i:s',
                strtotime($invoice['batas_pembayaran'])
            );

            $pembelianModel->update($invoice['id'], [
                'status_pembelian' => 'Gagal',
                'note' => "Transaksi tidak dapat dilanjutkan. Pembayaran hangus pada {$expiredAt}"
            ]);

            $harga = number_format($invoice['total_pembayaran'], 0, ',', '.');

            $waUser  = "*{$settings['web_title']}*\n\n";
            $waUser .= "*Invoice*: {$invoice['order_id']}\n";
            $waUser .= "*Produk*: {$invoice['produk']}\n";
            $waUser .= "*Harga*: Rp {$harga}\n";
            $waUser .= "*Status*: Gagal (Expired)\n";
            $waUser .= "---------------------------\n\n";
            $waUser .= "*Catatan*: Pembayaran hangus pada {$expiredAt}\n\n";
            $waUser .= "*Lihat Pesanan*\n" .
                base_url("id-id/invoices/{$invoice['order_id']}") . "\n\n";
            $waUser .= "*Terimakasih!*";

            $this->sendUserWhatsappMessage(
                $invoice['nomor_whatsapp'],
                $waUser
            );

            $waAdmin  = "*Admin {$settings['web_title']}*\n\n";
            $waAdmin .= "*Invoice*: {$invoice['order_id']}\n";
            $waAdmin .= "*Produk*: {$invoice['produk']}\n";
            $waAdmin .= "*Status*: Gagal (Expired)\n\n";
            $this->sendAdminWhatsappMessage(
                $settings['whatsapp_admin'],
                $waAdmin
            );
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => count($invoices) . ' invoice expired diproses'
        ]);
    }
    
    public function refundOrder()
    {
        $pembelianModel = new PembelianModel();
        $userModel = new UserModel();
        $db = \Config\Database::connect();
    
        $invoices = $pembelianModel
            ->where('status_pembayaran', 'Paid')
            ->where('status_pembelian', 'Gagal')
            ->where('status_refund', 'gagal')
            ->findAll();
    
        if (empty($invoices)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Tidak ada order yang perlu direfund'
            ]);
        }
    
        $results = [];
    
        foreach ($invoices as $invoice) {
    
            if (empty($invoice['user_id']) || $invoice['user_id'] === 'Tidak Login') {
                continue;
            }
    
            $db->transStart();
    
            $updated = $pembelianModel
                ->where('id', $invoice['id'])
                ->where('status_refund', 'gagal')
                ->set([
                    'status_refund' => 'proses',
                    'note' => 'Proses refund',
                ])
                ->update();
    
            if (!$updated) {
                $db->transRollback();
                continue;
            }
    
            $userModel
                ->where('id', $invoice['user_id'])
                ->set('balance', "balance + {$invoice['harga_jual']}", false)
                ->update();
    
            $pembelianModel->update($invoice['id'], [
                'status_pembelian' => 'Gagal',
                'status_refund' => 'berhasil',
                'note' => 'Saldo sudah dikembalikan'
            ]);
    
            $db->transComplete();
    
            if ($db->transStatus() === false) {
                $results[] = [
                    'success' => false,
                    'order_id' => $invoice['order_id'],
                    'message' => 'Gagal refund'
                ];
            } else {
                $results[] = [
                    'order_id' => $invoice['order_id'],
                    'success' => true,
                    'message' => 'Refund berhasil'
                ];
            }
        }
    
        return $this->response->setJSON([
            'success' => true,
            'results' => $results
        ]);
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
    
        $curl = null;
    
        return $response;
     }
    
     private function sendAdminWhatsappMessage($whatsappAdmin, $whatsappAdminMessage)
     {
        $apiProviderModel = new ApiProviderModel();
        $api = $apiProviderModel->where("kode", "Ft")->first();
    
        $curl = curl_init();
    
        $data = [
          "target" => $whatsappAdmin,
          "message" => $whatsappAdminMessage,
        ];
    
        curl_setopt_array($curl, [
          CURLOPT_URL => "https://api.fonnte.com/send",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_POST => true,
          CURLOPT_POSTFIELDS => $data,
          CURLOPT_HTTPHEADER => ["Authorization: " . $api["api_key"]],
        ]);
    
        $response = curl_exec($curl);
    
        $curl = null;
    
        return $response;
      }
}
