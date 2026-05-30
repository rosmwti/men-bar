<?php

if (!function_exists('responseJSON')) {
    function responseJSON($data, int $statusCode = 200, string $message = 'OK')
    {
        return service('response')
            ->setStatusCode($statusCode)
            ->setJSON([
                'status' => $statusCode >= 200 && $statusCode < 300,
                'message' => $message,
                'data' => $data,
            ]);
    }
}

if (!function_exists('responseError')) {
    function responseError(string $message, int $statusCode = 400, $errors = null)
    {
        $response = [
            'status' => false,
            'message' => $message,
        ];
        if ($errors !== null) {
            $response['errors'] = $errors;
        }
        return service('response')
            ->setStatusCode($statusCode)
            ->setJSON($response);
    }
}

if (!function_exists('responseUnauthorized')) {
    function responseUnauthorized()
    {
        return service('response')
            ->setStatusCode(401)
            ->setJSON([
                'status' => false,
                'code' => 401,
                'message' => 'Unauthenticated. Please login first.',
            ]);
    }
}

if (!function_exists('responseForbidden')) {
    function responseForbidden()
    {
        return service('response')
            ->setStatusCode(403)
            ->setJSON([
                'status' => false,
                'code' => 403,
                'message' => 'Forbidden. You do not have permission to access this resource.',
            ]);
    }
}

if (!function_exists('responsePaginated')) {
    function responsePaginated(array $data, int $total, int $currentPage, int $perPage, string $message = 'OK')
    {
        $totalPages = (int) ceil($total / $perPage);
        return service('response')
            ->setStatusCode(200)
            ->setJSON([
                'status' => true,
                'message' => $message,
                'data' => $data,
                'pagination' => [
                    'currentPage' => $currentPage,
                    'totalPages' => $totalPages,
                    'totalItems' => $total,
                    'perPage' => $perPage,
                ],
            ]);
    }
}

if (!function_exists('getApiKey')) {
    function getApiKey(): string
    {
        return 'mgmt_barang_cron_secret_2024';
    }
}
