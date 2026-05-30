<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;

class Errors extends BaseController
{
    use ResponseTrait;

    public function error403()
    {
        if ($this->isApiRequest()) {
            return responseForbidden();
        }
        return view('errors/html/error_403');
    }

    public function error401()
    {
        if ($this->isApiRequest()) {
            return responseUnauthorized();
        }
        return view('errors/html/error_401');
    }

    public function error404()
    {
        if ($this->isApiRequest()) {
            return responseError('Endpoint tidak ditemukan.', 404);
        }
        return view('errors/html/error_404');
    }

    public function error500()
    {
        if ($this->isApiRequest()) {
            return responseError('Terjadi kesalahan internal server.', 500);
        }
        return view('errors/html/error_500');
    }

    private function isApiRequest(): bool
    {
        $uri = service('request')->getUri()->getPath();
        return str_starts_with($uri, 'api/');
    }
}
