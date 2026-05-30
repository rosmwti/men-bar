<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SessionRBAC implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();

        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userRole = $session->get('role');

        if ($arguments === null || empty($arguments)) {
            return null;
        }

        $allowedRoles = $arguments;

        if (!in_array($userRole, $allowedRoles)) {
            return redirect()->to('/errors/403');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
