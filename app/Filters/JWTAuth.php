<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class JWTAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('jwt');
        helper('api');
        helper('auth');

        $token = getJWTFromRequest();

        if (!$token) {
            return responseUnauthorized();
        }

        try {
            $decoded = validateJWT($token);
            setUserData((object) $decoded->data);
        } catch (\Exception $e) {
            return responseUnauthorized();
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
