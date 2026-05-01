<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Controllers\BaseController;

class CekRegionml extends BaseController
{
    protected $session;
    protected $userModel;
    protected $cache;

    public function __construct()
    {
        $this->session = session();
        $this->userModel = new UserModel();
        $this->cache = \Config\Services::cache();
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

        $settings = $this->getSettingsData();
        $web = $settings;

        if ($this->request->getMethod() === 'post') {

            $uid = trim($this->request->getPost('uid'));
            $server = trim($this->request->getPost('server'));

            if (!$uid || !$server) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'UID dan Zone ID wajib diisi.'
                ]);
            }

            if (!ctype_digit($uid) || !ctype_digit($server)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'UID dan Zone ID harus berupa angka.'
                ]);
            }

            // 🔑 Cache key berdasarkan UID + Server
            $cacheKey = "cek_region_" . $uid . "_" . $server;

            // ✅ Jika ada di cache, langsung return
            $cached = $this->cache->get($cacheKey);
            if ($cached) {
                return $this->response->setJSON($cached);
            }

            try {

                $client = \Config\Services::curlrequest([
                    'timeout' => 10,
                    'http_errors' => false
                ]);

                $apiKey = getenv('CEKNICK_API_KEY');

                $response = $client->post(
                    'https://demobangirul.my.id/api/cek-region',
                    [
                        'headers' => [
                            'X-API-KEY' => $apiKey,
                            'Accept'    => 'application/json',
                        ],
                        'form_params' => [
                            'uid'    => $uid,
                            'server' => $server
                        ]
                    ]
                );

                $result = json_decode($response->getBody(), true);

                // ✅ Simpan ke cache 30 detik
                $this->cache->save($cacheKey, $result, 30);

                return $this->response->setJSON($result);

            } catch (\Exception $e) {

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menghubungi server API.'
                ]);
            }
        }

        return view("cekRegion", [
            "web" => $web,
            "userLogin" => $userLogin,
            "user" => $user,
        ]);
    }
}