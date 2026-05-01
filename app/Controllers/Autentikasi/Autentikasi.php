<?php

namespace App\Controllers\Autentikasi;

use App\Models\UserModel;
use App\Models\ApiProviderModel;
use App\Controllers\BaseController;
use OTPHP\TOTP;
use CodeIgniter\Email\Email;
use Google_Client;
use Google_Service_Oauth2;

class Autentikasi extends BaseController
{
  protected $userModel;
  protected $validation;
  protected $session;

  public function __construct()
  {
    $this->userModel = new UserModel();
    $this->validation = \Config\Services::validation();
    $this->session = \Config\Services::session();
  }


  public function redirect()
  {
    $client = new Google_Client();
    $client->setClientId(getenv("GOOGLE_CLIENT_ID"));
    $client->setClientSecret(getenv("GOOGLE_CLIENT_SECRET"));
    $client->setRedirectUri(base_url("id-id/auth/google/callback"));
    $client->addScope("email");
    $client->addScope("profile");

    return redirect()->to($client->createAuthUrl());
  }

  public function callback()
  {
    $client = new Google_Client();
    $client->setClientId(getenv("GOOGLE_CLIENT_ID"));
    $client->setClientSecret(getenv("GOOGLE_CLIENT_SECRET"));
    $client->setRedirectUri(base_url("id-id/auth/google/callback"));

    if ($this->request->getGet("code")) {
      $token = $client->fetchAccessTokenWithAuthCode(
        $this->request->getGet("code")
      );
      $client->setAccessToken($token["access_token"]);

      $googleService = new Google_Service_Oauth2($client);
      $googleUser = $googleService->userinfo->get();

      $userModel = new UserModel();
      $user = $userModel->where("email", $googleUser->email)->first();

      $username = explode("@", $googleUser->email)[0];

      $api_id = bin2hex(random_bytes(6));
      $api_key = bin2hex(random_bytes(20));

      if (!$user) {
        $userId = $userModel->insert([
          "nama" => $googleUser->name,
          "username" => $username,
          "email" => $googleUser->email,
          "password" => password_hash(
            bin2hex(random_bytes(8)),
            PASSWORD_DEFAULT
          ),
          "role" => "Basic",
          "is_2fa_enabled" => 0,
          "google_picture" => $googleUser->picture,
          "api_id" => $api_id,
          "api_key" => $api_key,
          "date_create" => date("Y-m-d H:i:s"),
        ]);
        $user = $userModel->find($userId);
      } else {
        $userModel->update($user["id"], [
          "google_picture" => $googleUser->picture,
        ]);
      }

      if ($user["is_2fa_enabled"]) {
        session()->set("2fa_temp_user", [
          "user_id" => $user["id"],
          "username" => $user["username"],
          "role" => $user["role"],
          "twofa_secret" => $user["twofa_secret"],
        ]);
        return redirect()->to("id-id/sign-in/verify-2fa");
      } else {
        $sessLogin = [
          "isLogin" => true,
          "user_id" => $user["id"],
          "username" => $user["username"],
          "role" => $user["role"],
        ];
        $this->session->set($sessLogin);

        session()->setFlashdata(
          "success",
          "Selamat datang " . $user["username"]
        );
        return redirect()->to(
          $user["role"] == "admin" ? "id-id/admin/dashboard" : "id-id/dashboard"
        );
      }
    } else {
      return redirect()
        ->to("id-id/sign-in")
        ->with("login_error", "Login Google gagal");
    }
  }

  public function login()
  {
    $userLogin = $this->session->has("isLogin");

    if ($userLogin) {
      return redirect()->to("id-id");
    }

    $username = "";
    $user = null;

    $settings = $this->getSettingsData();
    $web = $settings;

    $siteKey = getenv("SITE_KEY");
    $captchaEnabled = ENVIRONMENT !== "development";

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
      "siteKey" => $siteKey,
      "captchaEnabled" => $captchaEnabled,
    ];

    return view("autentikasi/masuk", $data);
  }

  public function validasiMasuk()
  {
    $data = $this->request->getPost();

    $data["username"] = htmlspecialchars(
      $data["username"],
      ENT_QUOTES,
      "UTF-8"
    );
    $data["password"] = htmlspecialchars(
      $data["password"],
      ENT_QUOTES,
      "UTF-8"
    );
    if (ENVIRONMENT !== "development") {
      $recaptchaResponse = $this->request->getPost("g-recaptcha-response");
      $secretKey = getenv("SECRET_KEY");

      $ch = curl_init();
      curl_setopt(
        $ch,
        CURLOPT_URL,
        "https://www.google.com/recaptcha/api/siteverify"
      );
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, [
        "secret" => $secretKey,
        "response" => $recaptchaResponse,
      ]);
      $response = curl_exec($ch);
      curl_close($ch);

      $responseData = json_decode($response);

      if (!$responseData || !$responseData->success) {
        session()->setFlashdata(
          "login_error",
          "Verifikasi reCAPTCHA gagal. Silakan coba lagi."
        );
        return redirect()
          ->to("id-id/sign-in")
          ->withInput();
      }
    }

    $user = $this->userModel->where("username", $data["username"])->first();

    if ($user && password_verify($data["password"], $user["password"])) {
      if ($user["is_2fa_enabled"]) {
        session()->set("2fa_temp_user", [
          "user_id" => $user["id"],
          "username" => $user["username"],
          "role" => $user["role"],
          "twofa_secret" => $user["twofa_secret"],
        ]);
        return redirect()->to("id-id/sign-in/verify-2fa");
      } else {
        $sessLogin = [
          "isLogin" => true,
          "user_id" => $user["id"],
          "username" => $user["username"],
          "role" => $user["role"],
        ];
        $this->session->set($sessLogin);

        session()->setFlashdata(
          "success",
          "Selamat datang " . $user["username"]
        );
        return redirect()->to(
          $user["role"] == "admin" ? "id-id/admin/dashboard" : "id-id/dashboard"
        );
      }
    } else {
      session()->setFlashdata(
        "login_error",
        "Username atau password yang Kamu masukkan salah. Silakan coba lagi."
      );
      return redirect()
        ->to("id-id/sign-in")
        ->withInput();
    }
  }

  public function verify2FA()
  {
    $tempUser = session()->get("2fa_temp_user");

    if (!$tempUser) {
      return redirect()->to("id-id/sign-in");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    return view("autentikasi/verify_2fa", [
      "username" => $tempUser["username"],
      "web" => $web,
    ]);
  }

  public function prosesVerify2FA()
  {
    $tempUser = session()->get("2fa_temp_user");
    if (!$tempUser) {
      return redirect()->to("id-id/sign-in");
    }

    $otp = $this->request->getPost("verify-code");
    $totp = TOTP::create($tempUser["twofa_secret"]);

    if ($totp->verify($otp)) {
      $this->session->remove("2fa_temp_user");
      $this->session->set([
        "isLogin" => true,
        "user_id" => $tempUser["user_id"],
        "username" => $tempUser["username"],
        "role" => $tempUser["role"],
      ]);

      session()->setFlashdata(
        "success",
        "Selamat datang " . $tempUser["username"]
      );
      return redirect()->to(
        $tempUser["role"] == "admin"
          ? "id-id/admin/dashboard"
          : "id-id/dashboard"
      );
    } else {
      session()->setFlashdata("error", "Kode OTP salah.");
      return redirect()
        ->back()
        ->withInput();
    }
  }

  public function daftar()
  {
    $userLogin = $this->session->has("isLogin");

    if ($userLogin) {
      return redirect()->to("id-id");
    }

    $username = "";
    $user = null;

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
    ];

    return view("autentikasi/daftar", $data);
  }

  public function validasiDaftar()
  {
    $data = $this->request->getPost();

    $data["username"] = htmlspecialchars(
      $data["username"],
      ENT_QUOTES,
      "UTF-8"
    );
    $data["nama"] = htmlspecialchars($data["nama"], ENT_QUOTES, "UTF-8");
    $data["email"] = htmlspecialchars($data["email"], ENT_QUOTES, "UTF-8");
    $data["whatsapp"] = htmlspecialchars(
      $data["whatsapp"],
      ENT_QUOTES,
      "UTF-8"
    );
    $data["password"] = htmlspecialchars(
      $data["password"],
      ENT_QUOTES,
      "UTF-8"
    );

    $this->validation->run($data, "register");

    $errors = $this->validation->getErrors();
    if ($errors) {
      session()->setFlashdata("error", $errors);
      return redirect()->to("id-id/sign-up");
    }

    $hashedPassword = password_hash($data["password"], PASSWORD_BCRYPT);

    $api_id = bin2hex(random_bytes(6));
    $api_key = bin2hex(random_bytes(20));

    $this->userModel->save([
      "username" => $data["username"],
      "nama" => $data["nama"],
      "email" => $data["email"],
      "whatsapp" => $data["whatsapp"],
      "password" => $hashedPassword,
      "balance" => 0,
      "role" => "Basic",
      "api_id" => $api_id,
      "api_key" => $api_key,
      "date_create" => date("Y-m-d H:i:s"),
    ]);

    session()->setFlashdata(
      "success",
      "Anda berhasil mendaftar, silahkan login"
    );
    return redirect()->to("id-id/sign-in");
  }

  public function resetPassword()
  {
    $userLogin = $this->session->has("isLogin");

    if ($userLogin) {
      return redirect()->to("id-id");
    }

    $username = "";
    $user = null;

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
    ];

    return view("autentikasi/reset-password", $data);
  }

  public function validasiResetPassword()
  {
    $nomorTelepon = htmlspecialchars($this->request->getPost("nomor_telepon"));
    $user = $this->userModel->where("whatsapp", $nomorTelepon)->first();

    if ($user) {
      $settings = $this->getSettingsData();

      $resetToken = bin2hex(random_bytes(16));
      $resetLink = base_url("id-id/verify-otp?token=$resetToken");

      $logo = base_url("/img/web/" . $settings["web_icon"]);

      $this->userModel->update($user["id"], [
        "reset_token" => $resetToken,
        "reset_token_expiry" => date("Y-m-d H:i:s", time() + 30 * 60),
      ]);

      $subject = "Verifikasi Reset Password";
      $message =
        "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Verifikasi OTP - " .
        $settings["web_title"] .
        "</title><style>* {box-sizing: border-box;}body {font-family: Arial, sans-serif;color: #fff;margin: 0;padding: 20px;overflow-x: hidden;}.container {width: 100%;max-width: 100%;margin: 0 auto;background-color: #111;border-radius: 8px;}.header {background-color: #f37a14;height: 10px;border-radius: 8px 8px 0 0;}.logo {padding: 20px;text-align: center;}.verify {padding: 20px;text-align: center;}.logo img {width: 50px;margin-bottom: 10px;margin-top: 50px;}.logo h1 {font-size: 24px;color: #fff;}.content {padding: 20px;}.content p {font-size: 16px;margin-bottom: 10px;}.invoice {background-color: #222;padding: 15px;border-radius: 8px;margin: 15px 0;}.invoice p {margin: 5px 0;}.button {background-color: #f37a14;color: white;text-decoration: none;padding: 10px 20px;border-radius: 5px;display: inline-block;margin-top: 20px;}.footer {background-color: #333;color: #888;padding: 20px;text-align: center;font-size: 14px;border-radius: 0 0 8px 8px;}.footer a {color: #f37a14;text-decoration: none;}</style></head><body><div class='container'><div class='header'></div><div class='logo'><img src='" .
        $logo .
        "' alt='" .
        strtoupper($settings["web_title"]) .
        " Logo'><h1>Verifikasi OTP - " .
        strtoupper($settings["web_title"]) .
        "</h1></div><div class='content'><p>Hi member setia " .
        strtoupper($settings["web_title"]) .
        ".</p><div class='invoice'><p>Kami menerima permintaan untuk verifikasi OTP pada akun Anda yang terhubung dengan nomor WhatsApp " .
        esc($user["whatsapp"]) .
        "</p><p>Link ini akan kadaluarsa dalam 30 menit</p></div><div class='verify'><p>Jika ini benar Anda, silakan klik tombol di bawah ini untuk verifikasi OTP</p><a href='" .
        $resetLink .
        "' class='button'>Verifikasi OTP</a><p>Jika Anda tidak meminta verifikasi OTP, abaikan email ini</p></div></div><div class='footer'><p>" .
        $settings["web_description"] .
        "</p><p><a href='mailto:" .
        $settings["email"] .
        "'>" .
        $settings["email"] .
        "</a></p><p>Copyright by " .
        strtoupper($settings["web_title"]) .
        ".</p></div></div></body></html>";

      if (!$this->kirimEmail($user["email"], $subject, $message)) {
        session()->setFlashdata("error", "Gagal mengirim email konfirmasi");
        return redirect()->to("id-id/forgot-password");
      }

      session()->setFlashdata(
        "success",
        "Kami telah mengirim email konfirmasi"
      );
      return redirect()->to("id-id/forgot-password");
    } else {
      session()->setFlashdata("error", "Nomor WhatsApp tidak ditemukan");
      return redirect()->to("id-id/forgot-password");
    }
  }

  public function verifikasiResetPassword()
  {
    $token = $this->request->getGet("token");
    $user = $this->userModel->where("reset_token", $token)->first();

    if (!$user || strtotime($user["reset_token_expiry"]) < time()) {
      session()->setFlashdata(
        "error",
        "Token tidak valid atau sudah kadaluarsa"
      );
      return redirect()->to("id-id/forgot-password");
    }

    // OTP
    $otp = rand(100000, 999999);
    $this->session->set("password_reset_otp", $otp);
    $this->session->set("reset_user_telephone", $user["whatsapp"]);
    $this->session->set("otp_created_at", time());

    $pesan = "$otp adalah kode verifikasi anda. Demi keamanan, jangan bagikan kode ini.";
    $berhasilKirim = $this->kirimWhatsAppOTP($user["whatsapp"], $pesan);

    if (!$berhasilKirim) {
      session()->setFlashdata(
        "error",
        "Gagal mengirim OTP ke WhatsApp. Coba beberapa saat lagi"
      );
      return redirect()->to("id-id/forgot-password");
    }

    $this->userModel->update($user["id"], [
      "reset_token" => null,
      "reset_token_expiry" => null,
      "last_reset_time" => date("Y-m-d H:i:s"),
    ]);

    session()->setFlashdata("success", "OTP telah dikirim ke WhatsApp Anda");
    return redirect()->to("id-id/verifikasi-otp");
  }

  public function otp()
  {
    $userLogin = $this->session->has("isLogin");

    if ($userLogin) {
      return redirect()->to("id-id");
    }

    $username = "";
    $user = null;

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
    ];

    return view("autentikasi/otp", $data);
  }

  public function validasiOtp()
  {
    $otpDimasukkan = htmlspecialchars($this->request->getPost("otp"));
    $otpDisimpan = $this->session->get("password_reset_otp");
    $otpCreatedAt = $this->session->get("otp_created_at");

    if (time() - $otpCreatedAt > 600) {
      session()->remove("password_reset_otp");
      session()->remove("otp_created_at");
      session()->setFlashdata("error", "Kode OTP telah kedaluwarsa");
      return redirect()->to("id-id/forgot-password");
    }

    if ($otpDimasukkan == $otpDisimpan) {
      session()->remove("password_reset_otp");
      session()->remove("otp_created_at");
      session()->setFlashdata(
        "success",
        "Kode OTP Terverifikasi, Silahkan masukkan password baru anda"
      );
      return redirect()->to("id-id/new-password");
    } else {
      session()->setFlashdata("error", "Kode OTP salah");
      return redirect()->to("id-id/verifikasi-otp");
    }
  }

  public function newPassword()
  {
    $userLogin = $this->session->has("isLogin");

    if ($userLogin) {
      return redirect()->to("id-id");
    }

    $username = "";
    $user = null;

    if (!$this->session->has("reset_user_telephone")) {
      session()->setFlashdata("error", "Data pengguna tidak ditemukan");
      return redirect()->to("id-id/forgot-password");
    }

    $settings = $this->getSettingsData();
    $web = $settings;

    $data = [
      "web" => $web,
      "userLogin" => $userLogin,
      "user" => $user,
    ];

    return view("autentikasi/new-password", $data);
  }

  public function validasiNewPassword()
  {
    if (!$this->session->has("reset_user_telephone")) {
      session()->setFlashdata("error", "Data pengguna tidak ditemukan");
      return redirect()->to("id-id/forgot-password");
    }

    $newPassword = htmlspecialchars($this->request->getPost("new_password"));
    $confirmPassword = htmlspecialchars(
      $this->request->getPost("confirm_password")
    );

    if (strlen($newPassword) < 6) {
      session()->setFlashdata(
        "error",
        "Password harus memiliki setidaknya 6 karakter"
      );
      return redirect()->to("id-id/new-password");
    }

    if ($newPassword !== $confirmPassword) {
      session()->setFlashdata(
        "error",
        "Password baru tidak sesuai dengan konfirmasi Password"
      );
      return redirect()->to("id-id/new-password");
    }

    $userModel = new UserModel();
    $userData = $userModel
      ->where("whatsapp", session()->get("reset_user_telephone"))
      ->first();

    if ($userData) {
      $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
      $userModel->update($userData["id"], ["password" => $hashedPassword]);

      session()->remove("reset_user_telephone");
      session()->setFlashdata(
        "success",
        "Password berhasil direset, Silakan login dengan password baru anda"
      );
      return redirect()->to("id-id/sign-in");
    } else {
      session()->setFlashdata("error", "Data pengguna tidak ditemukan");
      return redirect()->to("id-id/new-password");
    }
  }

  public function logout()
  {
    session()->destroy();
    return redirect()->to("id-id");
  }

  public function generateApi()
  {
    if ($this->request->isAJAX()) {
      $userId = session()->get("user_id");
      if (!$userId) {
        return $this->response->setJSON([
          "status" => "error",
          "message" => "Session user_id tidak ada",
        ]);
      }

      $api_id = bin2hex(random_bytes(6));
      $api_key = bin2hex(random_bytes(20));

      $userModel = new UserModel();

      $userModel->update($userId, [
        "api_id" => $api_id,
        "api_key" => $api_key,
      ]);

      return $this->response->setJSON([
        "status" => "success",
        "api_id" => $api_id,
        "api_key" => $api_key,
      ]);
    }
    return redirect()->to("/");
  }

  private function kirimWhatsAppOTP($nomorTelepon, $pesan)
  {
    $apiProviderModel = new ApiProviderModel();
    $api = $apiProviderModel->where("kode", "Ft")->first();

    $curl = curl_init();

    $data = [
      "target" => $nomorTelepon,
      "message" => $pesan,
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

  public function kirimEmail($to, $subject, $message)
{
    $settings = $this->getSettingsData();
    $email = \Config\Services::email();

    $email->setFrom($settings["email"], $settings["web_title"]);
    $email->setTo($to);
    $email->setSubject($subject);
    $email->setMessage($message);

    $email->setMailType('html');
    $email->setNewline("\r\n");
    $email->setCRLF("\r\n");

    if (!$email->send()) {
        log_message('error', print_r($email->printDebugger(['headers', 'subject', 'body']), true));
        return false;
    }

    return true;
}

}
