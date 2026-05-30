<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class Auth extends BaseController
{
    use ResponseTrait;

    public function login()
    {
        helper('jwt');
        helper('api');

        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return responseError('Validasi gagal.', 400, $this->validator->getErrors());
        }

        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $userModel = new UserModel();
        $user = $userModel->getUserByUsername($username);

        if (!$user) {
            return responseError('Username atau password salah.', 401);
        }

        if ($user['status'] !== 'aktif') {
            return responseError('Akun Anda tidak aktif. Hubungi administrator.', 401);
        }

        if (!password_verify($password, $user['password'])) {
            return responseError('Username atau password salah.', 401);
        }

        $tokenData = [
            'id_user' => $user['id_user'],
            'nama' => $user['nama'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];

        $token = generateJWT($tokenData);

        return responseJSON([
            'token' => $token,
            'user' => $tokenData,
        ], 200, 'Login berhasil.');
    }

    public function me()
    {
        helper('api');
        helper('auth');
        $userData = getUserData();

        return responseJSON([
            'user' => $userData,
        ], 200, 'Data user.');
    }

    public function refresh()
    {
        helper('jwt');
        helper('api');

        helper('auth');
        $userData = getUserData();
        if (!$userData) {
            return responseError('Unauthorized.', 401);
        }

        $tokenData = (array) $userData;
        $newToken = generateJWT($tokenData);

        return responseJSON([
            'token' => $newToken,
        ], 200, 'Token berhasil diperbarui.');
    }
}
