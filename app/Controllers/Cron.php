<?php

namespace App\Controllers;

use App\Services\ExpiredService;

class Cron extends BaseController
{
    public function updateExpired()
    {
        $apiKey = $this->request->getGet('api_key');

        if (!$apiKey || $apiKey !== getApiKey()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'API Key invalid.',
            ]);
        }

        $expiredService = new ExpiredService();
        $result = $expiredService->updateExpiredDetails();

        if ($result['success']) {
            return $this->response->setStatusCode(200)->setJSON($result);
        }

        return $this->response->setStatusCode(500)->setJSON($result);
    }
}
