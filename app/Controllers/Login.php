<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        helper('jwt');
        $session = session();

        if ($session->get('logged_in')) {
            return redirect()->to($this->getDashboardByRole($session->get('role')));
        }

        return view('auth/login');
    }

    public function proses()
    {
        helper('jwt');
        $session = session();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (!$username || !$password) {
            return redirect()->back()->with('error', 'Username dan password wajib diisi.');
        }

        $userModel = new UserModel();
        $user = $userModel->getUserByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Username atau password salah.');
        }

        if ($user['status'] !== 'aktif') {
            return redirect()->back()->with('error', 'Akun Anda tidak aktif.');
        }

        $tokenData = [
            'id_user' => $user['id_user'],
            'nama' => $user['nama'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];

        $token = generateJWT($tokenData);

        $session->set([
            'logged_in' => true,
            'id_user' => $user['id_user'],
            'nama' => $user['nama'],
            'username' => $user['username'],
            'role' => $user['role'],
            'token' => $token,
        ]);

        return redirect()->to($this->getDashboardByRole($user['role']))->with('success', 'Login berhasil. Selamat datang, ' . $user['nama'] . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }

    private function getDashboardByRole(string $role): string
    {
        return match ($role) {
            'staff' => '/dashboard-staff',
            'owner' => '/dashboard-owner',
            default => '/dashboard',
        };
    }
}
