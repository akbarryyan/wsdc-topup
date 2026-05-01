<?php

namespace App\Controllers\User;

use App\Models\UserModel;
use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Update extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
        $this->userModel = new UserModel();
    }

    public function updatePassword()
    {
        if (!$this->session->has('isLogin')) {
            return redirect()->to('/');
        }

        if (!$this->request->is('post')) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Invalid method');
        }

        $username = $this->session->get('username');
        $user = $this->userModel->where('username', $username)->first();

        if (!$user) {
            session()->setFlashdata('error', 'Akun tidak ditemukan.');
            return redirect()->to(base_url('id-id/dashboard/settings'));
        }

        // Tidak izinkan admin ubah password dari halaman ini
        if ($user['role'] === 'admin') {
            session()->setFlashdata('error', 'Admin tidak diizinkan mengubah password di sini.');
            return redirect()->to(base_url('id-id/dashboard/settings'));
        }

        if ($user['last_reset_time']) {
            $lastUpdate = strtotime($user['last_reset_time']);
            $now = time();
            $diffInDays = floor(($now - $lastUpdate) / (60 * 60 * 24));
            if ($diffInDays < 7) {
                session()->setFlashdata('error', 'Password hanya bisa diubah seminggu sekali.');
                return redirect()->to(base_url('id-id/dashboard/settings'));
            }
        }

        $currentPassword = $this->request->getPost('current_password');
        $newPassword     = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        if (empty($currentPassword)) {
            session()->setFlashdata('current_password_error', 'Password saat ini wajib diisi.');
            return redirect()->back()->withInput();
        }

        if (!password_verify($currentPassword, $user['password'])) {
            session()->setFlashdata('current_password_error', 'Password saat ini tidak sesuai.');
            return redirect()->back()->withInput();
        }

        if (empty($newPassword)) {
            session()->setFlashdata('new_password_error', 'Password baru wajib diisi.');
            return redirect()->back()->withInput();
        }

        if (strlen($newPassword) < 6) {
            session()->setFlashdata('new_password_error', 'Password baru minimal 6 karakter.');
            return redirect()->back()->withInput();
        }

        if (empty($confirmPassword)) {
            session()->setFlashdata('confirm_password_error', 'Konfirmasi password wajib diisi.');
            return redirect()->back()->withInput();
        }

        if ($confirmPassword !== $newPassword) {
            session()->setFlashdata('confirm_password_error', 'Konfirmasi password tidak cocok.');
            return redirect()->back()->withInput();
        }

        $this->userModel->update($user['id'], [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'last_reset_time' => date('Y-m-d H:i:s'),
        ]);

        log_message('info', 'User dengan ID ' . $user['id'] . ' mengubah password pada ' . date('Y-m-d H:i:s'));

        session()->setFlashdata('success', 'Password berhasil diperbarui.');
        return redirect()->to(base_url('id-id/dashboard/settings'));
    }

    public function updateProfil()
{
    if (!$this->session->has('isLogin')) {
        return redirect()->to('/');
    }

    $username = $this->session->get('username');
    $user = $this->userModel->where('username', $username)->first();

    $nama     = trim($this->request->getPost('nama'));
    $email    = trim($this->request->getPost('email'));
    $whatsapp = trim($this->request->getPost('whatsapp'));

    $hasError = false;

    if (empty($nama)) {
        session()->setFlashdata('nama_error', 'Name adalah field yang wajib di isi.');
        $hasError = true;
    } elseif (strlen($nama) < 5) {
        session()->setFlashdata('nama_error', 'Name field minimal 5 karakter.');
        $hasError = true;
    }

    if (empty($email)) {
        session()->setFlashdata('email_error', 'Email adalah field yang wajib di isi.');
        $hasError = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        session()->setFlashdata('email_error', 'Format email tidak valid.');
        $hasError = true;
    }

    if (empty($whatsapp)) {
        session()->setFlashdata('whatsapp_error', 'No. WhatsApp adalah field yang wajib diisi.');
        $hasError = true;
    }

    $whatsapp = preg_replace('/[^0-9]/', '', $whatsapp);

    if (strlen($whatsapp) < 8) {
        session()->setFlashdata('whatsapp_error', 'No. WhatsApp tidak valid.');
        $hasError = true;
    }

    if ($hasError) {
        return redirect()->back()->withInput();
    }

    $this->userModel->update($user['id'], [
        'nama' => $nama,
        'email' => $email,
        'whatsapp' => $whatsapp
    ]);

    session()->setFlashdata('success', 'Profil berhasil diperbarui.');
    return redirect()->to(base_url('id-id/dashboard/settings'));
}

    public function updateApi()
    {
        if (!$this->session->has('isLogin')) {
            return redirect()->to('/');
        }

        $username = $this->session->get('username');
        $user = $this->userModel->where('username', $username)->first();

        $whitelist_ip = trim($this->request->getPost('whitelist_ip'));

        $hasError = false;

        if (!empty($whitelist_ip)) {
            $ips = array_map('trim', explode(',', $whitelist_ip));
            foreach ($ips as $ip) {
                if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                    session()->setFlashdata('whitelist_ip_error', 'IP tidak valid.');
                    $hasError = true;
                    break;
                }
            }
        }

        if ($hasError) {
            return redirect()->back()->withInput();
        }

        $this->userModel->update($user['id'], [
            'whitelist_ip' => $whitelist_ip,
            'last_reset_time'  => date('Y-m-d H:i:s')
        ]);

        session()->setFlashdata('success', 'Api berhasil diperbarui.');
        return redirect()->to(base_url('id-id/dashboard/settings'));
    }
}
