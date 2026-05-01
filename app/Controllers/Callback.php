<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Controllers\BaseController;
use App\Libraries\AkunGameService;
use App\Models\PembelianModel;
use App\Models\JokiModel;
use App\Models\TopupModel;
use App\Models\UserModel;
use App\Models\ApiProviderModel;
use CodeIgniter\API\ResponseTrait;

class Callback extends BaseController
{
    use ResponseTrait;

    public function __construct()
{
    $this->pembelianModel = new PembelianModel();
    $this->topupModel = new TopupModel();
    $this->jokiModel = new JokiModel();
}

    private function fulfillAkunGamePurchase(int $pembelianId): array
    {
        return (new AkunGameService())->fulfillPembelian($pembelianId);
    }

    private function processPaidPakasirOrder(?array $invoice, ?array $invoiceJoki): void
    {
        $settings = $this->getSettingsData();
        $apiProviderModel = new ApiProviderModel();

        $orderData = [
            "status_pembayaran" => "Paid",
            "status_pembelian" => "Proses",
            "note" => "Pembelian sedang di proses",
        ];

        if ($invoice) {
            $this->pembelianModel->update($invoice["id"], $orderData);

            if ($invoice["provider"] == "Vip") {
                $apiVip = $apiProviderModel->where("kode", "Vip")->first();
                $apiId = $apiVip["api_id"];
                $apiKey = $apiVip["api_key"];

                $data = [
                    "key" => $apiKey,
                    "sign" => md5($apiId . $apiKey),
                    "type" => "order",
                    "service" => $invoice["kode_produk"],
                    "data_no" => $invoice["uid"],
                    "data_zone" => $invoice["server"] == "NoServer" ? "" : $invoice["server"],
                ];

                $ch = curl_init("https://vip-reseller.co.id/api/game-feature");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                $responseData = json_decode(curl_exec($ch), true);
                curl_close($ch);

                if (isset($responseData["data"])) {
                    $this->pembelianModel->update($invoice["id"], [
                        "trx_id" => $responseData["data"]["trxid"],
                    ]);
                }
            } elseif ($invoice["provider"] == "DF") {
                $apiDF = $apiProviderModel->where("kode", "DF")->first();
                $userdigi = $apiDF["api_id"];
                $apiKey = $apiDF["api_key"];

                $postData = [
                    "username" => $userdigi,
                    "buyer_sku_code" => $invoice["kode_produk"],
                    "customer_no" => $invoice["server"] === "NoServer"
                        ? strval($invoice["uid"])
                        : strval($invoice["uid"]) . strval($invoice["server"]),
                    "ref_id" => $invoice["order_id"],
                    "sign" => md5($userdigi . $apiKey . strval($invoice["order_id"])),
                ];

                $ch = curl_init("https://api.digiflazz.com/v1/transaction");
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
                curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
                $responseData = json_decode(curl_exec($ch), true);
                curl_close($ch);

                if (isset($responseData["data"])) {
                    $statusDf = $responseData["data"]["status"] ?? "";
                    $messageDf = $responseData["data"]["message"] ?? "";
                    $statusPembelian = $statusDf == "Sukses" ? "Sukses" : ($statusDf == "Gagal" ? "Gagal" : "Proses");

                    $this->pembelianModel->update($invoice["id"], [
                        "status_pembelian" => $statusPembelian,
                        "note" => $messageDf,
                    ]);
                }
            } elseif ($invoice["provider"] == "Manual") {
                $this->fulfillAkunGamePurchase((int) $invoice["id"]);
            }

            $this->sendUserWhatsappMessage(
                $invoice["nomor_whatsapp"],
                "*{$settings["web_title"]}*\n\nPembayaran pesanan {$invoice["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n---------------------------\n\n*Lihat Pesanan*\n" . base_url("id-id/invoices/" . $invoice["order_id"]) . "\n\n*Terimakasih!*"
            );
        }

        if ($invoiceJoki) {
            $this->jokiModel->update($invoiceJoki["id"], $orderData);
            $this->sendUserWhatsappMessage(
                $invoiceJoki["nomor_whatsapp"],
                "*{$settings["web_title"]}*\n\nPembayaran pesanan {$invoiceJoki["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n---------------------------\n\n*Lihat Pesanan*\n" . base_url("id-id/invoices/" . $invoiceJoki["order_id"]) . "\n\n*Terimakasih!*"
            );
        }
    }

    public function callbackPakasir()
    {
        $request = service("request");
        $payload = json_decode($request->getBody(), true);

        if (!isset($payload["order_id"], $payload["amount"], $payload["project"], $payload["status"])) {
            return $this->response->setJSON([
                "success" => false,
                "message" => "Payload Pakasir tidak lengkap",
            ])->setStatusCode(400);
        }

        if ($payload["status"] !== "completed") {
            return $this->response->setJSON([
                "success" => true,
                "message" => "Status ignored",
            ]);
        }

        $apiProviderModel = new ApiProviderModel();
        $api = $apiProviderModel->where("kode", "Pk")->first();

        if (!$api || empty($api["api_id"]) || empty($api["api_key"])) {
            return $this->response->setJSON([
                "success" => false,
                "message" => "Konfigurasi Pakasir belum lengkap",
            ])->setStatusCode(400);
        }

        if ($payload["project"] !== $api["api_id"]) {
            return $this->response->setJSON([
                "success" => false,
                "message" => "Project Pakasir tidak sesuai",
            ])->setStatusCode(400);
        }

        $orderId = (string) $payload["order_id"];
        $amount = (int) $payload["amount"];

        $invoice = $this->pembelianModel
            ->where("order_id", $orderId)
            ->where("status_pembayaran", "Unpaid")
            ->first();

        $invoiceJoki = $this->jokiModel
            ->where("order_id", $orderId)
            ->where("status_pembayaran", "Unpaid")
            ->first();

        if (!$invoice && !$invoiceJoki) {
            return $this->response->setJSON([
                "success" => false,
                "message" => "Invoice tidak ditemukan atau sudah dibayar",
            ])->setStatusCode(404);
        }

        $targetInvoice = $invoice ?: $invoiceJoki;
        $expectedAmounts = [(int) $targetInvoice["harga_jual"], (int) $targetInvoice["total_pembayaran"]];

        if (!in_array($amount, $expectedAmounts, true)) {
            return $this->response->setJSON([
                "success" => false,
                "message" => "Amount Pakasir tidak sesuai",
            ])->setStatusCode(400);
        }

        $detailUrl = "https://app.pakasir.com/api/transactiondetail?" . http_build_query([
            "project" => $api["api_id"],
            "amount" => $amount,
            "order_id" => $orderId,
            "api_key" => $api["api_key"],
        ]);

        $ch = curl_init($detailUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $detailResponse = curl_exec($ch);
        curl_close($ch);

        $detailData = json_decode($detailResponse, true);
        $transaction = $detailData["transaction"] ?? null;

        if (
            !$transaction ||
            ($transaction["status"] ?? null) !== "completed" ||
            (string) ($transaction["order_id"] ?? "") !== $orderId
        ) {
            return $this->response->setJSON([
                "success" => false,
                "message" => "Validasi transaksi Pakasir gagal",
            ])->setStatusCode(400);
        }

        $this->processPaidPakasirOrder($invoice, $invoiceJoki);

        return $this->response->setJSON([
            "success" => true,
            "message" => "Webhook Pakasir processed",
        ]);
    }

    public function callbackTokopay()
    {
        $settings = $this->getSettingsData();

        $apiProviderModel = new ApiProviderModel();
        $apiPd = $apiProviderModel->where("kode", "Pd")->first();

        $merchant_id = $apiPd["api_id"];
        $secret_key = $apiPd["api_key"];

        $callbackIP = "178.128.104.179";

        if ($_SERVER["REMOTE_ADDR"] !== $callbackIP) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $request = service("request");
        $json = $request->getBody();
        $data = json_decode($json, true);

        if (isset($data["status"], $data["reff_id"], $data["signature"])) {
            $status = $data["status"];
            if ($status === "Success") {
                $ref_id = $data["reff_id"];

                $signature_from_tokopay = $data["signature"];
                $signature_validation = md5(
                    $merchant_id . ":" . $secret_key . ":" . $ref_id
                );

                if ($signature_from_tokopay === $signature_validation) {
                    $pembelianModel = new PembelianModel();
                    $jokiModel = new JokiModel();

                    $invoice = $pembelianModel
                        ->where("order_id", $ref_id)
                        ->where("status_pembayaran", "Unpaid")
                        ->first();

                    $invoiceJoki = $jokiModel
                        ->where("order_id", $ref_id)
                        ->where("status_pembayaran", "Unpaid")
                        ->first();

                    if ($invoice || $invoiceJoki) {
                        $orderData = [
                            "status_pembayaran" => "Paid",
                            "status_pembelian" => "Proses",
                            "note" => "Pembelian sedang di proses",
                        ];

                        if ($invoice) {
                            $pembelianModel->update($invoice["id"], $orderData);
                        }

                        if ($invoiceJoki) {
                            $jokiModel->update($invoiceJoki["id"], $orderData);
                        }

                        if ($invoice) {

    if ($invoice["provider"] == "Vip") {

        $apiVip = $apiProviderModel->where("kode", "Vip")->first();
        $apiId = $apiVip["api_id"];
        $apiKey = $apiVip["api_key"];
        $sign = md5($apiId . $apiKey);

        $data = [
            "key" => $apiKey,
            "sign" => $sign,
            "type" => "order",
            "service" => $invoice["kode_produk"],
            "data_no" => $invoice["uid"],
            "data_zone" => $invoice["server"] == "NoServer" ? "" : $invoice["server"],
        ];

        $ch = curl_init("https://vip-reseller.co.id/api/game-feature");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $result = curl_exec($ch);
        $responseData = json_decode($result, true);
        curl_close($ch);

        if (isset($responseData["data"])) {
            $pembelianModel->update($invoice["id"], [
                "trx_id" => $responseData["data"]["trxid"]
            ]);
        }

    } elseif ($invoice["provider"] == "DF") {

        $apiDF = $apiProviderModel->where("kode", "DF")->first();
        $userdigi = $apiDF["api_id"];
        $apiKey = $apiDF["api_key"];

        $postData = [
            "username" => $userdigi,
            "buyer_sku_code" => $invoice["kode_produk"],
            "customer_no" => $invoice["server"] === "NoServer"
                ? strval($invoice["uid"])
                : strval($invoice["uid"]) . strval($invoice["server"]),
            "ref_id" => $invoice["order_id"],
            "sign" => md5($userdigi . $apiKey . strval($invoice["order_id"])),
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

            $statusDf = $responseData["data"]["status"] ?? "";
            $messageDf = $responseData["data"]["message"] ?? "";

            if ($statusDf == "Gagal") {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Gagal",
                    "note" => $messageDf
                ]);

            } elseif ($statusDf == "Sukses") {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Sukses",
                    "note" => $messageDf
                ]);

            } else {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Proses",
                    "note" => $messageDf
                ]);

            }

        }

    } elseif ($invoice["provider"] == "Manual") {

        $pembelianModel->update($invoice["id"], [
            "note" => "Pesanan sedang di proses",
        ]);
        $this->fulfillAkunGamePurchase((int) $invoice["id"]);

    } else {

        $pembelianModel->update($invoice["id"], [
            "status_pembelian" => "Gagal",
            "note" => "Provider tidak ditemukan",
        ]);

    }

}

                        if ($invoiceJoki) {
                            $jokiModel->update($invoiceJoki["id"], [
                                "status_pembayaran" => "Paid",
                                "status_pembelian" => "Proses",
                                "note" => "Pesanan sedang di proses",
                            ]);

                            $whatsappMessage = "*{$settings["web_title"]}*\n\n";
                            $whatsappMessage .= "Pembayaran pesanan {$invoiceJoki["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n";
                            $whatsappMessage .=
                                "---------------------------\n\n";
                            $whatsappMessage .=
                                "*Lihat Pesanan*\n" .
                                base_url(
                                    "id-id/invoices/" . $invoiceJoki["order_id"]
                                ) .
                                "\n\n";
                            $whatsappMessage .= "*Terimakasih!*";

                            $this->sendUserWhatsappMessage(
                                $invoiceJoki["nomor_whatsapp"],
                                $whatsappMessage
                            );

                            $whatsappAdminMessage = "*{$settings["web_title"]}*\n\n";
                            $whatsappAdminMessage .= "Pembayaran pesanan {$invoiceJoki["order_id"]} *Terkonfirmasi* saat ini pesanan sedang di *Proses*\n";
                            $whatsappAdminMessage .=
                                "---------------------------\n\n";
                            $whatsappAdminMessage .=
                                "*Lihat Pesanan*\n" .
                                base_url(
                                    "id-id/invoices/" . $invoiceJoki["order_id"]
                                ) .
                                "\n\n";
                            $whatsappAdminMessage .= "*Terimakasih!*";

                            $this->sendAdminWhatsappMessage(
                                $settings["whatsapp_admin"],
                                $whatsappAdminMessage
                            );
                        }

                        if ($invoice) {
                            $whatsappMessage = "*{$settings["web_title"]}*\n\n";
                            $whatsappMessage .= "Pembayaran pesanan {$invoice["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n";
                            $whatsappMessage .=
                                "---------------------------\n\n";
                            $whatsappMessage .=
                                "*Lihat Pesanan*\n" .
                                base_url(
                                    "id-id/invoices/" . $invoice["order_id"]
                                ) .
                                "\n\n";
                            $whatsappMessage .= "*Terimakasih!*";

                            $this->sendUserWhatsappMessage(
                                $invoice["nomor_whatsapp"],
                                $whatsappMessage
                            );

                            $whatsappAdminMessage = "Admin *{$settings["web_title"]}*\n\n";
                            $whatsappAdminMessage .= "Pembayaran pesanan {$invoice["order_id"]} *Terkonfirmasi* saat ini pesanan sedang di *Proses*\n";
                            $whatsappAdminMessage .=
                                "---------------------------\n\n";
                            $whatsappAdminMessage .=
                                "*Lihat Pesanan*\n" .
                                base_url(
                                    "id-id/invoices/" . $invoice["order_id"]
                                ) .
                                "\n\n";
                            $whatsappAdminMessage .= "*Terimakasih!*";

                            $this->sendAdminWhatsappMessage(
                                $settings["whatsapp_admin"],
                                $whatsappAdminMessage
                            );
                        }
                    } else {
                        $topupModel = new TopupModel();
                        $topup = $topupModel
                            ->where("topup_id", $ref_id)
                            ->where("status", "Unpaid")
                            ->first();

                        if ($topup) {
                            $userModel = new UserModel();
                            $user = $userModel->find($topup["user_id"]);

                            $newBalance = $user["balance"] + $topup["nominal"];
                            $userModel->update($topup["user_id"], [
                                "balance" => $newBalance,
                            ]);

                            $topupModel->update($topup["id"], [
                                "status" => "PAID",
                            ]);

                            $totalTopup = $topupModel
                                ->where("user_id", $user["id"])
                                ->where("status", "PAID")
                                ->selectSum("nominal")
                                ->first();

                            $totalTopupUser =
                                (int) ($totalTopup["nominal"] ?? 0);

                            if ($totalTopupUser < 100000) {
                                $newRole = "Member";
                            } elseif (
                                $totalTopupUser >= 100000 &&
                                $totalTopupUser < 1000000
                            ) {
                                $newRole = "Basic";
                            } elseif (
                                $totalTopupUser >= 1000000 &&
                                $totalTopupUser < 10000000
                            ) {
                                $newRole = "Gold";
                            } else {
                                $newRole = "Platinum";
                            }

                            if ($newRole !== $user["role"]) {
                                $userModel->update($user["id"], [
                                    "role" => $newRole,
                                ]);
                            }
                        }
                    }

                    return $this->respond(["status" => true]);
                } else {
                    return $this->respond(["error" => "Invalid Signature"]);
                }
            } else {
                return $this->respond([
                    "error" => "Status payment tidak success",
                ]);
            }
        } else {
            return $this->respond(["error" => "Data json tidak sesuai"]);
        }
    }

    public function callbackTripay()
    {
        $settings = $this->getSettingsData();

        $apiProviderModel = new ApiProviderModel();
        $apiTp = $apiProviderModel->where("kode", "Tp")->first();

        $merchant_id = $apiTp["api_id"];
        $apiKey = $apiTp["api_key"];
        $privateKey = $apiTp["private_key"];

        $request = service("request");
        $json = $request->getBody();

        $callbackSignature = $_SERVER["HTTP_X_CALLBACK_SIGNATURE"] ?? "";
        $callbackEvent = $_SERVER["HTTP_X_CALLBACK_EVENT"] ?? "";

        $signature = hash_hmac("sha256", $json, $privateKey);

        if (!hash_equals($signature, $callbackSignature)) {
            return $this->response
                ->setJSON([
                    "success" => false,
                    "message" => "Invalid signature",
                ])
                ->setStatusCode(400);
        }

        $data = json_decode($json, true);

        if (JSON_ERROR_NONE !== json_last_error()) {
            log_message(
                "error",
                "Tripay callback invalid json: " . json_last_error_msg()
            );
            return $this->response
                ->setJSON([
                    "success" => false,
                    "message" => "Invalid data sent by payment gateway",
                ])
                ->setStatusCode(400);
        }

        if (strtolower($callbackEvent) !== "payment_status") {
            log_message(
                "warning",
                "Tripay callback unrecognized event: " . $callbackEvent
            );
            return $this->response
                ->setJSON([
                    "success" => false,
                    "message" =>
                        "Unrecognized callback event: " . $callbackEvent,
                ])
                ->setStatusCode(400);
        }

        try {
            if (
                !isset(
                    $data["status"],
                    $data["merchant_ref"],
                    $data["is_closed_payment"]
                )
            ) {
                return $this->response
                    ->setJSON([
                        "success" => false,
                        "message" => "Data JSON tidak lengkap",
                    ])
                    ->setStatusCode(400);
            }

            $payment_MerchantRef = $data["merchant_ref"];
            $payment_Status = strtoupper((string) $data["status"]);
            $payment_StatusKode = (int) $data["is_closed_payment"];

            if ($payment_Status === "PAID" && $payment_StatusKode === 1) {
                $pembelianModel = new PembelianModel();
                $jokiModel = new JokiModel();

                $invoice = $pembelianModel
                    ->where("order_id", $payment_MerchantRef)
                    ->where("status_pembayaran", "Unpaid")
                    ->first();

                $invoiceJoki = $jokiModel
                    ->where("order_id", $payment_MerchantRef)
                    ->where("status_pembayaran", "Unpaid")
                    ->first();

                if ($invoice || $invoiceJoki) {
                    $orderData = [
                        "status_pembayaran" => "Paid",
                        "status_pembelian" => "Proses",
                        "note" => "Pembelian sedang di proses",
                    ];

                    if ($invoice) {
                        $pembelianModel->update($invoice["id"], $orderData);
                    }

                    if ($invoiceJoki) {
                        $jokiModel->update($invoiceJoki["id"], $orderData);
                    }

                    if ($invoice) {

    if ($invoice["provider"] == "Vip") {

        $apiVip = $apiProviderModel->where("kode", "Vip")->first();
        $apiId = $apiVip["api_id"];
        $apiKey = $apiVip["api_key"];
        $sign = md5($apiId . $apiKey);

        $data = [
            "key" => $apiKey,
            "sign" => $sign,
            "type" => "order",
            "service" => $invoice["kode_produk"],
            "data_no" => $invoice["uid"],
            "data_zone" => $invoice["server"] == "NoServer" ? "" : $invoice["server"],
        ];

        $ch = curl_init("https://vip-reseller.co.id/api/game-feature");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $result = curl_exec($ch);
        $responseData = json_decode($result, true);
        curl_close($ch);

        if (isset($responseData["data"])) {
            $pembelianModel->update($invoice["id"], [
                "trx_id" => $responseData["data"]["trxid"],
            ]);
        }

    } elseif ($invoice["provider"] == "DF") {

        $apiDF = $apiProviderModel->where("kode", "DF")->first();
        $userdigi = $apiDF["api_id"];
        $apiKey = $apiDF["api_key"];

        $postData = [
            "username" => $userdigi,
            "buyer_sku_code" => $invoice["kode_produk"],
            "customer_no" => $invoice["server"] === "NoServer"
                ? strval($invoice["uid"])
                : strval($invoice["uid"]) . strval($invoice["server"]),
            "ref_id" => $invoice["order_id"],
            "sign" => md5($userdigi . $apiKey . strval($invoice["order_id"])),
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

            $statusDf = $responseData["data"]["status"] ?? "";
            $messageDf = $responseData["data"]["message"] ?? "";

            if ($statusDf == "Gagal") {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Gagal",
                    "note" => $messageDf
                ]);

            } elseif ($statusDf == "Sukses") {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Sukses",
                    "note" => $messageDf
                ]);

            } else {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Proses",
                    "note" => $messageDf
                ]);

            }

        }

    } elseif ($invoice["provider"] == "Manual") {

        $pembelianModel->update($invoice["id"], [
            "note" => "Pesanan sedang di proses"
        ]);
        $this->fulfillAkunGamePurchase((int) $invoice["id"]);

    } else {

        $pembelianModel->update($invoice["id"], [
            "status_pembelian" => "Gagal",
            "note" => "Provider tidak ditemukan"
        ]);

    }

}

                    if ($invoiceJoki) {
                        $jokiModel->update($invoiceJoki["id"], [
                            "status_pembayaran" => "Paid",
                            "status_pembelian" => "Proses",
                            "note" => "Pesanan sedang di proses",
                        ]);

                        $whatsappMessage = "*{$settings["web_title"]}*\n\n";
                        $whatsappMessage .= "Pembayaran pesanan {$invoiceJoki["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n";
                        $whatsappMessage .= "---------------------------\n\n";
                        $whatsappMessage .=
                            "*Lihat Pesanan*\n" .
                            base_url(
                                "id-id/invoices/" . $invoiceJoki["order_id"]
                            ) .
                            "\n\n";
                        $whatsappMessage .= "*Terimakasih!*";

                        $this->sendUserWhatsappMessage(
                            $invoiceJoki["nomor_whatsapp"],
                            $whatsappMessage
                        );

                        $whatsappAdminMessage = "*{$settings["web_title"]}*\n\n";
                        $whatsappAdminMessage .= "Pembayaran pesanan {$invoiceJoki["order_id"]} *Terkonfirmasi* saat ini pesanan sedang di *Proses*\n";
                        $whatsappAdminMessage .=
                            "---------------------------\n\n";
                        $whatsappAdminMessage .=
                            "*Lihat Pesanan*\n" .
                            base_url(
                                "id-id/invoices/" . $invoiceJoki["order_id"]
                            ) .
                            "\n\n";
                        $whatsappAdminMessage .= "*Terimakasih!*";

                        $this->sendAdminWhatsappMessage(
                            $settings["whatsapp_admin"],
                            $whatsappAdminMessage
                        );
                    }

                    if ($invoice) {
                        $whatsappMessage = "*{$settings["web_title"]}*\n\n";
                        $whatsappMessage .= "Pembayaran pesanan {$invoice["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n";
                        $whatsappMessage .= "---------------------------\n\n";
                        $whatsappMessage .=
                            "*Lihat Pesanan*\n" .
                            base_url("id-id/invoices/" . $invoice["order_id"]) .
                            "\n\n";
                        $whatsappMessage .= "*Terimakasih!*";

                        $this->sendUserWhatsappMessage(
                            $invoice["nomor_whatsapp"],
                            $whatsappMessage
                        );

                        $whatsappAdminMessage = "Admin *{$settings["web_title"]}*\n\n";
                        $whatsappAdminMessage .= "Pembayaran pesanan {$invoice["order_id"]} *Terkonfirmasi* saat ini pesanan sedang di *Proses*\n";
                        $whatsappAdminMessage .=
                            "---------------------------\n\n";
                        $whatsappAdminMessage .=
                            "*Lihat Pesanan*\n" .
                            base_url("id-id/invoices/" . $invoice["order_id"]) .
                            "\n\n";
                        $whatsappAdminMessage .= "*Terimakasih!*";

                        $this->sendAdminWhatsappMessage(
                            $settings["whatsapp_admin"],
                            $whatsappAdminMessage
                        );
                    }
                } else {
                    $topupModel = new TopupModel();
                    $topup = $topupModel
                        ->where("topup_id", $payment_MerchantRef)
                        ->where("status", "Unpaid")
                        ->first();

                    if ($topup) {
                        $userModel = new UserModel();
                        $user = $userModel->find($topup["user_id"]);

                        $newBalance = $user["balance"] + $topup["nominal"];
                        $userModel->update($topup["user_id"], [
                            "balance" => $newBalance,
                        ]);

                        $topupModel->update($topup["id"], ["status" => "PAID"]);

                        $totalTopup = $topupModel
                            ->where("user_id", $user["id"])
                            ->where("status", "PAID")
                            ->selectSum("nominal")
                            ->first();

                        $totalTopupUser = (int) ($totalTopup["nominal"] ?? 0);

                        if ($totalTopupUser < 100000) {
                            $newRole = "Member";
                        } elseif (
                            $totalTopupUser >= 100000 &&
                            $totalTopupUser < 1000000
                        ) {
                            $newRole = "Basic";
                        } elseif (
                            $totalTopupUser >= 1000000 &&
                            $totalTopupUser < 10000000
                        ) {
                            $newRole = "Gold";
                        } else {
                            $newRole = "Platinum";
                        }

                        if ($newRole !== $user["role"]) {
                            $userModel->update($user["id"], [
                                "role" => $newRole,
                            ]);
                        }
                    }
                }

                return $this->response->setJSON([
                    "success" => true,
                    "message" => "Transaksi Berhasil Di Bayar",
                ]);
            } elseif (
                $payment_Status === "EXPIRED" ||
                ($payment_Status === "EXPIRED" && $payment_StatusKode == 2)
            ) {
                $topupModel = new TopupModel();
                $topup = $topupModel
                    ->where("topup_id", $payment_MerchantRef)
                    ->where("status", "Unpaid")
                    ->first();

                if ($topup) {
                    $topupModel->update($topup["id"], ["status" => "Gagal"]);
                }

                return $this->response->setJSON([
                    "success" => true,
                    "message" => "Transaksi Expired",
                ]);
            } elseif (
                $payment_Status === "PENDING" &&
                $payment_StatusKode === 0
            ) {
                return $this->response->setJSON([
                    "success" => true,
                    "message" => "Status pending",
                ]);
            } else {
                throw new \Exception(
                    "Status tidak dikenali: " . $payment_Status
                );
            }
        } catch (\Exception $e) {
            log_message(
                "error",
                "Tripay callback exception: " . $e->getMessage()
            );
            return $this->response
                ->setJSON(["success" => false, "message" => $e->getMessage()])
                ->setStatusCode(500);
        }
    }

    public function callbackSakurupiah()
    {
        $settings = $this->getSettingsData();

        $apiProviderModel = new ApiProviderModel();
        $apiPd = $apiProviderModel->where("kode", "Sr")->first();

        $merchant_id = $apiPd["api_id"];
        $apiKey = $apiPd["api_key"];

        $request = service("request");
        $json = $request->getBody();

        $callbackSignature = $_SERVER["HTTP_X_CALLBACK_SIGNATURE"] ?? "";
        $signature = hash_hmac("sha256", $json, $apiKey);

        if ($callbackSignature !== $signature) {
            exit(
                json_encode([
                    "success" => false,
                    "message" => "Invalid signature",
                ])
            );
        }

        $data = json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            exit(
                json_encode([
                    "success" => false,
                    "message" => "Invalid JSON data",
                ])
            );
        }

        if (
            !isset($_SERVER["HTTP_X_CALLBACK_EVENT"]) ||
            $_SERVER["HTTP_X_CALLBACK_EVENT"] !== "payment_status"
        ) {
            exit(
                json_encode([
                    "success" => false,
                    "message" => "Unrecognized callback event",
                ])
            );
        }

        try {
            if (!isset($data["status"], $data["merchant_ref"])) {
                exit(
                    json_encode([
                        "success" => false,
                        "message" => "Data JSON tidak lengkap",
                    ])
                );
            }

            $payment_TrxID = $data["trx_id"];
            $payment_MerchantRef = $data["merchant_ref"];
            $payment_Status = $data["status"];
            $payment_StatusKode = $data["status_kode"];

            if ($payment_Status === "berhasil" && $payment_StatusKode == 1) {
                $pembelianModel = new PembelianModel();
                $jokiModel = new JokiModel();

                $invoice = $pembelianModel
                    ->where("order_id", $payment_MerchantRef)
                    ->where("status_pembayaran", "Unpaid")
                    ->first();

                $invoiceJoki = $jokiModel
                    ->where("order_id", $payment_MerchantRef)
                    ->where("status_pembayaran", "Unpaid")
                    ->first();

                if ($invoice || $invoiceJoki) {
                    $orderData = [
                        "status_pembayaran" => "Paid",
                        "status_pembelian" => "Proses",
                        "note" => "Pembelian sedang di proses",
                    ];

                    if ($invoice) {
                        $pembelianModel->update($invoice["id"], $orderData);
                    }

                    if ($invoiceJoki) {
                        $jokiModel->update($invoiceJoki["id"], $orderData);
                    }

                    if ($invoice) {

    if ($invoice["provider"] == "Vip") {

        $apiVip = $apiProviderModel->where("kode", "Vip")->first();
        $apiId = $apiVip["api_id"];
        $apiKey = $apiVip["api_key"];
        $sign = md5($apiId . $apiKey);

        $data = [
            "key" => $apiKey,
            "sign" => $sign,
            "type" => "order",
            "service" => $invoice["kode_produk"],
            "data_no" => $invoice["uid"],
            "data_zone" => $invoice["server"] == "NoServer" ? "" : $invoice["server"],
        ];

        $ch = curl_init("https://vip-reseller.co.id/api/game-feature");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $result = curl_exec($ch);
        $responseData = json_decode($result, true);
        curl_close($ch);

        if (isset($responseData["data"])) {
            $pembelianModel->update($invoice["id"], [
                "trx_id" => $responseData["data"]["trxid"]
            ]);
        }

    } elseif ($invoice["provider"] == "DF") {

        $apiDF = $apiProviderModel->where("kode", "DF")->first();
        $userdigi = $apiDF["api_id"];
        $apiKey = $apiDF["api_key"];

        $postData = [
            "username" => $userdigi,
            "buyer_sku_code" => $invoice["kode_produk"],
            "customer_no" => $invoice["server"] === "NoServer"
                ? strval($invoice["uid"])
                : strval($invoice["uid"]) . strval($invoice["server"]),
            "ref_id" => $invoice["order_id"],
            "sign" => md5($userdigi . $apiKey . strval($invoice["order_id"])),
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

            $statusDf = $responseData["data"]["status"] ?? "";
            $messageDf = $responseData["data"]["message"] ?? "";

            if ($statusDf == "Gagal") {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Gagal",
                    "note" => $messageDf
                ]);

            } elseif ($statusDf == "Sukses") {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Sukses",
                    "note" => $messageDf
                ]);

            } else {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Proses",
                    "note" => $messageDf
                ]);

            }

        }

    } elseif ($invoice["provider"] == "Manual") {

        $pembelianModel->update($invoice["id"], [
            "note" => "Pesanan sedang di proses"
        ]);
        $this->fulfillAkunGamePurchase((int) $invoice["id"]);

    } else {

        $pembelianModel->update($invoice["id"], [
            "status_pembelian" => "Gagal",
            "note" => "Provider tidak ditemukan"
        ]);

    }

}

                    if ($invoiceJoki) {
                        $jokiModel->update($invoiceJoki["id"], [
                            "status_pembayaran" => "Paid",
                            "status_pembelian" => "Proses",
                            "note" => "Pesanan sedang di proses",
                        ]);

                        $whatsappMessage = "*{$settings["web_title"]}*\n\n";
                        $whatsappMessage .= "Pembayaran pesanan {$invoiceJoki["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n";
                        $whatsappMessage .= "---------------------------\n\n";
                        $whatsappMessage .=
                            "*Lihat Pesanan*\n" .
                            base_url(
                                "id-id/invoices/" . $invoiceJoki["order_id"]
                            ) .
                            "\n\n";
                        $whatsappMessage .= "*Terimakasih!*";

                        $this->sendUserWhatsappMessage(
                            $invoiceJoki["nomor_whatsapp"],
                            $whatsappMessage
                        );

                        $whatsappAdminMessage = "*{$settings["web_title"]}*\n\n";
                        $whatsappAdminMessage .= "Pembayaran pesanan {$invoiceJoki["order_id"]} *Terkonfirmasi* saat ini pesanan sedang di *Proses*\n";
                        $whatsappAdminMessage .=
                            "---------------------------\n\n";
                        $whatsappAdminMessage .=
                            "*Lihat Pesanan*\n" .
                            base_url(
                                "id-id/invoices/" . $invoiceJoki["order_id"]
                            ) .
                            "\n\n";
                        $whatsappAdminMessage .= "*Terimakasih!*";

                        $this->sendAdminWhatsappMessage(
                            $settings["whatsapp_admin"],
                            $whatsappAdminMessage
                        );
                    }

                    if ($invoice) {
                        $whatsappMessage = "*{$settings["web_title"]}*\n\n";
                        $whatsappMessage .= "Pembayaran pesanan {$invoice["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n";
                        $whatsappMessage .= "---------------------------\n\n";
                        $whatsappMessage .=
                            "*Lihat Pesanan*\n" .
                            base_url("id-id/invoices/" . $invoice["order_id"]) .
                            "\n\n";
                        $whatsappMessage .= "*Terimakasih!*";

                        $this->sendUserWhatsappMessage(
                            $invoice["nomor_whatsapp"],
                            $whatsappMessage
                        );

                        $whatsappAdminMessage = "Admin *{$settings["web_title"]}*\n\n";
                        $whatsappAdminMessage .= "Pembayaran pesanan {$invoice["order_id"]} *Terkonfirmasi* saat ini pesanan sedang di *Proses*\n";
                        $whatsappAdminMessage .=
                            "---------------------------\n\n";
                        $whatsappAdminMessage .=
                            "*Lihat Pesanan*\n" .
                            base_url("id-id/invoices/" . $invoice["order_id"]) .
                            "\n\n";
                        $whatsappAdminMessage .= "*Terimakasih!*";

                        $this->sendAdminWhatsappMessage(
                            $settings["whatsapp_admin"],
                            $whatsappAdminMessage
                        );
                    }
                } else {
                    $topupModel = new TopupModel();
                    $topup = $topupModel
                        ->where("topup_id", $payment_MerchantRef)
                        ->where("status", "Unpaid")
                        ->first();

                    if ($topup) {
                        $userModel = new UserModel();
                        $user = $userModel->find($topup["user_id"]);

                        $newBalance = $user["balance"] + $topup["nominal"];
                        $userModel->update($topup["user_id"], [
                            "balance" => $newBalance,
                        ]);

                        $topupModel->update($topup["id"], ["status" => "PAID"]);

                        // hitung total topup dan update role
                        $totalTopup = $topupModel
                            ->where("user_id", $user["id"])
                            ->where("status", "PAID")
                            ->selectSum("nominal")
                            ->first();

                        $totalTopupUser = (int) ($totalTopup["nominal"] ?? 0);

                        if ($totalTopupUser < 100000) {
                            $newRole = "Member";
                        } elseif (
                            $totalTopupUser >= 100000 &&
                            $totalTopupUser < 1000000
                        ) {
                            $newRole = "Basic";
                        } elseif (
                            $totalTopupUser >= 1000000 &&
                            $totalTopupUser < 10000000
                        ) {
                            $newRole = "Gold";
                        } else {
                            $newRole = "Platinum";
                        }

                        if ($newRole !== $user["role"]) {
                            $userModel->update($user["id"], [
                                "role" => $newRole,
                            ]);
                        }
                    }
                }

                exit(
                    json_encode([
                        "success" => true,
                        "message" => "Transaksi Berhasil Di Bayar",
                    ])
                );
            } elseif (
                $payment_Status === "expired" &&
                $payment_StatusKode == 2
            ) {
                // update transaksi ke Kadaluarsa
                $topupModel = new TopupModel();
                $topup = $topupModel
                    ->where("topup_id", $payment_MerchantRef)
                    ->where("status", "Unpaid")
                    ->first();

                if ($topup) {
                    $updateStatusTopup = $topupModel->update($topup["id"], [
                        "status" => "Gagal",
                    ]);
                } else {
                    $topupData = [
                        "status" => "Gagal",
                    ];

                    $topupModel->update($topup["id"], $topupData);
                }

                exit(
                    json_encode([
                        "success" => true,
                        "message" => "Transaksi Expired",
                    ])
                );
            } elseif (
                $payment_Status === "pending" &&
                $payment_StatusKode == 0
            ) {
                exit(
                    json_encode([
                        "success" => true,
                        "message" => "Status pending",
                    ])
                );
            } else {
                throw new \Exception("Status tidak dikenali");
            }

            exit(
                json_encode([
                    "success" => true,
                    "message" => "Callback diproses",
                ])
            );
        } catch (\Exception $e) {
            exit(
                json_encode(["success" => false, "message" => $e->getMessage()])
            );
        }
    }
    
    public function callbackDuitku()
    {
        $settings = $this->getSettingsData();

        $apiProviderModel = new ApiProviderModel();
        $apiTp = $apiProviderModel->where("kode", "Dk")->first();

        $merchantCode = $apiTp["api_id"];
        $apiKey = $apiTp["api_key"];

        $request = service("request");

        $data = $request->getPost();
        if (empty($data)) {
            $data = json_decode($request->getBody(), true);
        }

        if (
            !isset(
                $data["merchantOrderId"],
                $data["amount"],
                $data["signature"]
            )
        ) {
            http_response_code(400);
            echo "Bad Parameter";
            return;
        }

        $amount = $data["amount"];
        $merchantOrderId = $data["merchantOrderId"];
        $signature = $data["signature"];
        $resultCode = $data["resultCode"] ?? null;

        // Validasi Signature
        $calcSignature = md5(
            $merchantCode . $amount . $merchantOrderId . $apiKey
        );

        if ($signature !== $calcSignature) {
            http_response_code(403);
            echo "Bad Signature";
            return;
        }

        // WAJIB! Kirim response SUCCESS dulu sebelum proses panjang
        http_response_code(200);
        echo "SUCCESS";
        flush();
        if (function_exists("fastcgi_finish_request")) {
            fastcgi_finish_request();
        }

        // Mulai update database setelah response dikirim
        if ($resultCode == "00") {
            $pembelianModel = new PembelianModel();
            $jokiModel = new JokiModel();
            $topupModel = new TopupModel();
            $userModel = new UserModel();

            $invoice = $pembelianModel
                ->where("order_id", $merchantOrderId)
                ->first();
            $invoiceJoki = $jokiModel
                ->where("order_id", $merchantOrderId)
                ->first();
            $topup = $topupModel->where("topup_id", $merchantOrderId)->first();

            if ($invoice || $invoiceJoki) {
                $orderData = [
                    "status_pembayaran" => "Paid",
                    "status_pembelian" => "Proses",
                    "note" => "Pembelian sedang di proses",
                ];

                if ($invoice) {
                    $pembelianModel->update($invoice["id"], $orderData);
                }

                if ($invoiceJoki) {
                    $jokiModel->update($invoiceJoki["id"], $orderData);
                }

                if ($invoice) {

    if ($invoice["provider"] == "Vip") {

        $apiVip = $apiProviderModel->where("kode", "Vip")->first();
        $apiId = $apiVip["api_id"];
        $apiKey = $apiVip["api_key"];
        $sign = md5($apiId . $apiKey);

        $data = [
            "key" => $apiKey,
            "sign" => $sign,
            "type" => "order",
            "service" => $invoice["kode_produk"],
            "data_no" => $invoice["uid"],
            "data_zone" => $invoice["server"] == "NoServer" ? "" : $invoice["server"],
        ];

        $ch = curl_init("https://vip-reseller.co.id/api/game-feature");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $result = curl_exec($ch);
        $responseData = json_decode($result, true);
        curl_close($ch);

        if (isset($responseData["data"])) {
            $pembelianModel->update($invoice["id"], [
                "trx_id" => $responseData["data"]["trxid"]
            ]);
        }

    } elseif ($invoice["provider"] == "DF") {

        $apiDF = $apiProviderModel->where("kode", "DF")->first();
        $userdigi = $apiDF["api_id"];
        $apiKey = $apiDF["api_key"];

        $postData = [
            "username" => $userdigi,
            "buyer_sku_code" => $invoice["kode_produk"],
            "customer_no" => $invoice["server"] === "NoServer"
                ? strval($invoice["uid"])
                : strval($invoice["uid"]) . strval($invoice["server"]),
            "ref_id" => $invoice["order_id"],
            "sign" => md5($userdigi . $apiKey . strval($invoice["order_id"])),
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

            $statusDf = $responseData["data"]["status"] ?? "";
            $messageDf = $responseData["data"]["message"] ?? "";

            if ($statusDf == "Gagal") {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Gagal",
                    "note" => $messageDf
                ]);

            } elseif ($statusDf == "Sukses") {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Sukses",
                    "note" => $messageDf
                ]);

            } else {

                $pembelianModel->update($invoice["id"], [
                    "status_pembelian" => "Proses",
                    "note" => $messageDf
                ]);

            }

        }

    } elseif ($invoice["provider"] == "Manual") {

        $pembelianModel->update($invoice["id"], [
            "note" => "Pesanan sedang di proses"
        ]);
        $this->fulfillAkunGamePurchase((int) $invoice["id"]);

    } else {

        $pembelianModel->update($invoice["id"], [
            "status_pembelian" => "Gagal",
            "note" => "Provider tidak ditemukan"
        ]);

    }

}

                if ($invoiceJoki) {
                    $jokiModel->update($invoiceJoki["id"], [
                        "status_pembayaran" => "Paid",
                        "status_pembelian" => "Proses",
                        "note" => "Pesanan sedang di proses",
                    ]);

                    $whatsappMessage = "*{$settings["web_title"]}*\n\n";
                    $whatsappMessage .= "Pembayaran pesanan {$invoiceJoki["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n";
                    $whatsappMessage .= "---------------------------\n\n";
                    $whatsappMessage .=
                        "*Lihat Pesanan*\n" .
                        base_url("id-id/invoices/" . $invoiceJoki["order_id"]) .
                        "\n\n";
                    $whatsappMessage .= "*Terimakasih!*";

                    $this->sendUserWhatsappMessage(
                        $invoiceJoki["nomor_whatsapp"],
                        $whatsappMessage
                    );

                    $whatsappAdminMessage = "*{$settings["web_title"]}*\n\n";
                    $whatsappAdminMessage .= "Pembayaran pesanan {$invoiceJoki["order_id"]} *Terkonfirmasi* saat ini pesanan sedang di *Proses*\n";
                    $whatsappAdminMessage .= "---------------------------\n\n";
                    $whatsappAdminMessage .=
                        "*Lihat Pesanan*\n" .
                        base_url("id-id/invoices/" . $invoiceJoki["order_id"]) .
                        "\n\n";
                    $whatsappAdminMessage .= "*Terimakasih!*";

                    $this->sendAdminWhatsappMessage(
                        $settings["whatsapp_admin"],
                        $whatsappAdminMessage
                    );
                }

                if ($invoice) {
                    $whatsappMessage = "*{$settings["web_title"]}*\n\n";
                    $whatsappMessage .= "Pembayaran pesanan {$invoice["order_id"]} *Terkonfirmasi* saat ini pesanan anda sedang di *Proses*\n";
                    $whatsappMessage .= "---------------------------\n\n";
                    $whatsappMessage .=
                        "*Lihat Pesanan*\n" .
                        base_url("id-id/invoices/" . $invoice["order_id"]) .
                        "\n\n";
                    $whatsappMessage .= "*Terimakasih!*";

                    $this->sendUserWhatsappMessage(
                        $invoice["nomor_whatsapp"],
                        $whatsappMessage
                    );

                    $whatsappAdminMessage = "Admin *{$settings["web_title"]}*\n\n";
                    $whatsappAdminMessage .= "Pembayaran pesanan {$invoice["order_id"]} *Terkonfirmasi* saat ini pesanan sedang di *Proses*\n";
                    $whatsappAdminMessage .= "---------------------------\n\n";
                    $whatsappAdminMessage .=
                        "*Lihat Pesanan*\n" .
                        base_url("id-id/invoices/" . $invoice["order_id"]) .
                        "\n\n";
                    $whatsappAdminMessage .= "*Terimakasih!*";

                    $this->sendAdminWhatsappMessage(
                        $settings["whatsapp_admin"],
                        $whatsappAdminMessage
                    );
                }
            } else {
                $topupModel = new TopupModel();
                $topup = $topupModel
                    ->where("topup_id", $payment_MerchantRef)
                    ->where("status", "Unpaid")
                    ->first();

                if ($topup) {
                    $userModel = new UserModel();
                    $user = $userModel->find($topup["user_id"]);

                    $newBalance = $user["balance"] + $topup["nominal"];
                    $userModel->update($topup["user_id"], [
                        "balance" => $newBalance,
                    ]);

                    $topupModel->update($topup["id"], ["status" => "PAID"]);

                    // hitung total topup dan update role
                    $totalTopup = $topupModel
                        ->where("user_id", $user["id"])
                        ->where("status", "PAID")
                        ->selectSum("nominal")
                        ->first();

                    $totalTopupUser = (int) ($totalTopup["nominal"] ?? 0);

                    if ($totalTopupUser < 100000) {
                        $newRole = "Member";
                    } elseif (
                        $totalTopupUser >= 100000 &&
                        $totalTopupUser < 1000000
                    ) {
                        $newRole = "Basic";
                    } elseif (
                        $totalTopupUser >= 1000000 &&
                        $totalTopupUser < 10000000
                    ) {
                        $newRole = "Gold";
                    } else {
                        $newRole = "Platinum";
                    }

                    if ($newRole !== $user["role"]) {
                        $userModel->update($user["id"], ["role" => $newRole]);
                    }
                }
            }
        }

        return;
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

    private function sendAdminWhatsappMessage(
        $whatsappAdmin,
        $whatsappAdminMessage
    ) {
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

        curl_close($curl);

        return $response;
    }
}
