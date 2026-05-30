<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RBAC implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('api');
        helper('jwt');
        helper('auth');

        $userData = getUserData();

        if (!$userData || !isset($userData->role)) {
            $token = getJWTFromRequest();
            if ($token) {
                try {
                    $decoded = validateJWT($token);
                    setUserData((object) $decoded->data);
                    $userData = getUserData();
                } catch (\Exception $e) {
                    return responseUnauthorized();
                }
            }
        }

        if (!$userData || !isset($userData->role)) {
            return responseUnauthorized();
        }

        if ($arguments === null || empty($arguments)) {
            return null;
        }

        $allowedRoles = $arguments;

        if (!in_array($userData->role, $allowedRoles)) {
            return responseForbidden();
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
