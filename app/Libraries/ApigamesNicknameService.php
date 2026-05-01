<?php

namespace App\Libraries;

use App\Models\ApiProviderModel;

class ApigamesNicknameService
{
    private const GAME_MAP = [
        'mobile-legends' => 'mobilelegend',
        'mobilelegend' => 'mobilelegend',
        'ml' => 'mobilelegend',
        'mlbb' => 'mobilelegend',
        'free-fire' => 'freefire',
        'freefire' => 'freefire',
        'ff' => 'freefire',
        'higgs' => 'higgs',
        'higgs-domino' => 'higgs',
        'higgs-domino-island' => 'higgs',
    ];

    public function check(string $userId, string $code): array
    {
        $userId = trim($userId);
        $code = strtolower(trim($code));

        if ($userId === '' || $code === '') {
            return [
                'status' => false,
                'message' => 'Parameter tidak lengkap',
            ];
        }

        if (!isset(self::GAME_MAP[$code])) {
            return [
                'status' => false,
                'message' => 'Game tidak didukung APIGames',
            ];
        }

        $credentials = $this->getCredentials();
        if (!$credentials['status']) {
            return $credentials;
        }

        $merchantId = $credentials['merchant_id'];
        $secretKey = $credentials['secret_key'];
        $gameCode = self::GAME_MAP[$code];
        $signature = md5($merchantId . $secretKey);
        $endpoint = sprintf(
            'https://v1.apigames.id/merchant/%s/cek-username/%s',
            rawurlencode($merchantId),
            rawurlencode($gameCode)
        );

        $client = \Config\Services::curlrequest([
            'timeout' => 15,
            'http_errors' => false,
        ]);

        try {
            $response = $client->get($endpoint, [
                'headers' => [
                    'Accept' => 'application/json',
                ],
                'query' => [
                    'user_id' => $userId,
                    'signature' => $signature,
                ],
            ]);

            $body = json_decode($response->getBody(), true);
            if (!is_array($body)) {
                return [
                    'status' => false,
                    'message' => 'Response APIGames tidak valid',
                ];
            }

            if ((int) ($body['status'] ?? 0) !== 1 || isset($body['error_msg'])) {
                return [
                    'status' => false,
                    'message' => $body['error_msg'] ?? $body['message'] ?? 'Validasi APIGames gagal',
                ];
            }

            $isValid = (bool) ($body['data']['is_valid'] ?? false);
            $nickname = trim((string) ($body['data']['username'] ?? ''));

            if (!$isValid || $nickname === '') {
                return [
                    'status' => false,
                    'message' => $body['message'] ?? 'Nickname tidak ditemukan',
                ];
            }

            return [
                'status' => true,
                'message' => $body['message'] ?? 'Data Found',
                'data' => [
                    'username' => $nickname,
                    'nickname' => $nickname,
                    'region' => '',
                    'game_code' => $gameCode,
                ],
            ];
        } catch (\Throwable $e) {
            return [
                'status' => false,
                'message' => 'Gagal menghubungi APIGames',
            ];
        }
    }

    private function getCredentials(): array
    {
        $databaseCredentials = $this->getDatabaseCredentials();
        if ($databaseCredentials !== null) {
            return [
                'status' => true,
                'merchant_id' => $databaseCredentials['merchant_id'],
                'secret_key' => $databaseCredentials['secret_key'],
            ];
        }

        $envCredentials = $this->getEnvCredentials();
        if ($envCredentials !== null) {
            return [
                'status' => true,
                'merchant_id' => $envCredentials['merchant_id'],
                'secret_key' => $envCredentials['secret_key'],
            ];
        }

        return [
            'status' => false,
            'message' => 'Konfigurasi APIGames belum lengkap',
        ];
    }

    private function getDatabaseCredentials(): ?array
    {
        try {
            $apiProviderModel = new ApiProviderModel();
            $api = $apiProviderModel->where('kode', 'AG')->first();

            if (!$api) {
                $api = $apiProviderModel
                    ->groupStart()
                    ->where('provider', 'APIGames')
                    ->orWhere('provider', 'ApiGames')
                    ->orWhere('provider', 'Apigames')
                    ->groupEnd()
                    ->first();
            }
        } catch (\Throwable $e) {
            return null;
        }

        $merchantId = trim((string) ($api['api_id'] ?? ''));
        $secretKey = trim((string) ($api['api_key'] ?? ''));

        if ($merchantId === '' || $secretKey === '') {
            return null;
        }

        return [
            'merchant_id' => $merchantId,
            'secret_key' => $secretKey,
        ];
    }

    private function getEnvCredentials(): ?array
    {
        $merchantId = trim((string) (getenv('APIGAMES_MERCHANT_ID') ?: ''));
        $secretKey = trim((string) (getenv('APIGAMES_SECRET_KEY') ?: ''));

        if ($merchantId === '' || $secretKey === '') {
            return null;
        }

        return [
            'merchant_id' => $merchantId,
            'secret_key' => $secretKey,
        ];
    }
}
