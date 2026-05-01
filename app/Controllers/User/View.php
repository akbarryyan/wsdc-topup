<?php

namespace App\Controllers\User;

use App\Models\UserModel;
use App\Models\PembelianModel;
use App\Models\TopupModel;
use App\Models\MetodePembayaranModel;
use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use OTPHP\TOTP;
use Endroid\QrCode\Builder\Builder;

class View extends BaseController
{
    protected $session;
    
    public function __construct()
    {
        $this->session = session();
        $this->userModel = new UserModel();
    }
    
    public function dashboard()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
          return redirect()->to('/');
        }

        $pembelianModel = new PembelianModel();
        $newTransaksi = $pembelianModel
          ->where('user_id', $user['id'])
          ->where('DATE(created_at)', date('Y-m-d'))
          ->orderBy('created_at', 'DESC')
          ->limit(10)
          ->findAll();
          
        if (count($newTransaksi) > 10) {
            $newTransaksi = array_slice($newTransaksi, 0, 10);
        }
        
        $totalTransaksiNew = $pembelianModel
          ->where('user_id', $user['id'])
          ->where('DATE(created_at)', date('Y-m-d'))
          ->countAllResults();
          
        $totalTrxPendingNew = $pembelianModel
          ->where('user_id', $user['id'])
          ->where('DATE(created_at)', date('Y-m-d'))
          ->where('status_pembelian', 'Pending')
          ->countAllResults();
          
        $totalTrxProsesNew = $pembelianModel
          ->where('user_id', $user['id'])
          ->where('DATE(created_at)', date('Y-m-d'))
          ->where('status_pembelian', 'Proses')
          ->countAllResults();
          
        $totalTrxSuksesNew = $pembelianModel
          ->where('user_id', $user['id'])
          ->where('DATE(created_at)', date('Y-m-d'))
          ->where('status_pembelian', 'Sukses')
          ->countAllResults();
          
        $totalTrxGagalNew = $pembelianModel
          ->where('user_id', $user['id'])
          ->where('DATE(created_at)', date('Y-m-d'))
          ->where('status_pembelian', 'Gagal')
          ->countAllResults();
          
        $totalPembelian = $pembelianModel
          ->selectSum('harga_jual')
          ->where('user_id', $user['id'])
          ->where('status_pembelian', 'Sukses')
          ->where('DATE(created_at)', date('Y-m-d'))
          ->first();
        
        $totalNominalPembelian = $totalPembelian['harga_jual'] ?? 0;
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'newTransaksi' => $newTransaksi,
            'totalTransaksiNew' => $totalTransaksiNew,
            'totalTrxPendingNew' => $totalTrxPendingNew,
            'totalTrxProsesNew' => $totalTrxProsesNew,
            'totalTrxSuksesNew' => $totalTrxSuksesNew,
            'totalTrxGagalNew' => $totalTrxGagalNew,
            'totalNominalPembelian' => $totalNominalPembelian,
        ];
        
        return view('user/dashboard', $data);
    }
    
    
    public function history()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
          return redirect()->to('/');
        }

        $pembelianModel = new PembelianModel();
        $transaksi = $pembelianModel->where('user_id', $user['id'])->orderBy('created_at', 'DESC')->findAll();
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'transaksi' => $transaksi,
        ];

        return view('user/history', $data);
    }
    
    public function akun()
    {
        if (!$this->session->has('isLogin')) {
            return redirect()->to('/');
        }
    
        $username = $this->session->get('username');
        $user = $this->userModel->where('username', $username)->first();
        $settings = $this->getSettingsData();
    
        $totp = TOTP::create();
        $totp->setLabel($username);
        $totp->setIssuer(strtoupper($settings['web_title']));
    
        $otpUri = $totp->getProvisioningUri();
    
        session()->set('twofa_secret_temp', $totp->getSecret());
    
        $qrImage = Builder::create()
            ->data($otpUri)
            ->size(300)
            ->margin(10)
            ->build();
    
        $data = [
            'web' => $settings,
            'userLogin' => true,
            'user' => $user,
            'qr' => $qrImage->getDataUri(),
        ];
    
        return view('user/akun', $data);
    }
    
    public function verifikasiAktifkan2FA()
    {
        if (!$this->session->has('isLogin')) {
            return redirect()->to('/');
        }
    
        $username = $this->session->get('username');
        $user = $this->userModel->where('username', $username)->first();
    
        $otp = $this->request->getPost('verify-code');
        $secret = session()->get('twofa_secret_temp');
    
        if (!$secret) {
            return redirect()->back()->with('error', 'Kode rahasia tidak ditemukan. Silakan ulangi proses');
        }
    
        $totp = TOTP::create($secret);
    
        if ($totp->verify($otp)) {
            $this->userModel->update($user['id'], [
                'twofa_secret' => $secret,
                'is_2fa_enabled' => 1
            ]);
            session()->remove('twofa_secret_temp');
            return redirect()->to('/id-id/dashboard/settings')->with('success', '2FA berhasil diaktifkan');
        } else {
            return redirect()->back()->with('error', 'Kode OTP salah.');
        }
    }
    
    public function disable2FA()
    {
        if (!$this->session->has('isLogin')) {
            return redirect()->to('/id-id/sign-in');
        }
    
        $username = session()->get('username');
        $user = $this->userModel->where('username', $username)->first();
    
        if (!$user || !$user['is_2fa_enabled'] || !$user['twofa_secret']) {
            return redirect()->back()->with('error', '2FA tidak aktif atau data tidak ditemukan.');
        }
    
        $otp = $this->request->getPost('verify-code');
    
        if (!$otp) {
            return redirect()->back()->with('error', 'Kode OTP diperlukan.');
        }
    
        $totp = TOTP::create($user['twofa_secret']);
    
        if ($totp->verify($otp)) {
            $this->userModel->update($user['id'], [
                'twofa_secret' => null,
                'is_2fa_enabled' => 0
            ]);
    
            return redirect()->to('/id-id/dashboard/settings')->with('success', 'Two Factor Authentication berhasil dinonaktifkan.');
        } else {
            return redirect()->back()->with('error', 'Kode OTP salah.');
        }
    }

    public function topup()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
          return redirect()->to('/');
        }
        
        $metodeModel = new MetodePembayaranModel();
        $metode = $metodeModel
                ->where('web_manage', 'topup-saldo')
                ->findAll();
        
        $topupModel = new TopupModel();
        $topup = $topupModel->where('user_id', $user['id'])->orderBy('created_at', 'DESC')->findAll();
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'topup' => $topup,
            'metode' => $metode,
        ];

        return view('user/topup', $data);
    }
    
    public function reload()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
          return redirect()->to('/');
        }
        
        $metodeModel = new MetodePembayaranModel();
        $metode = $metodeModel->findAll();
        
        $topupModel = new TopupModel();
        $topup = $topupModel->where('user_id', $user['id'])->orderBy('created_at', 'DESC')->findAll();
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'topup' => $topup,
            'metode' => $metode,
        ];

        return view('user/reload', $data);
    }
    
    public function invoice($topupID)
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
          return redirect()->to('/');
        }
        
        $topupModel = new TopupModel();
        $invoice = $topupModel->where('topup_id', $topupID)->first();
        
        if ($invoice) {
            $settings = $this->getSettingsData();
            $web = $settings;
    
            $data = [
                'web' => $web,
                'userLogin' => $userLogin,
                'user' => $user,
                'invoice' => $invoice,
            ];
    
            return view('user/invoice', $data);
        } else {
            throw PageNotFoundException::forPageNotFound();
        }
    }
    
}