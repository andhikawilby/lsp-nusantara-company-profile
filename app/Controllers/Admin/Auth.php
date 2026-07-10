<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function login()
    {
        return view('admin/auth/login');
    }

    public function attemptLogin()
    {
        // Rate limit: 5 attempt per IP per menit (login-form abuse / brute force)
        // IP di-sanitize karena IPv6 (::1, dll) mengandung ':' yang reserved di cache key.
        $throttler = service('throttler');
        $ipKey     = preg_replace('/[^a-zA-Z0-9]/', '_', $this->request->getIPAddress() ?: 'unknown');
        $bucket    = 'login_' . $ipKey;
        if ($throttler->check($bucket, 5, MINUTE) === false) {
            return redirect()->back()->withInput()->with(
                'error',
                'Terlalu banyak percobaan login. Coba lagi dalam ' . $throttler->getTokenTime() . ' detik.'
            );
        }

        $rules = [
            'login'    => 'required|min_length[3]|max_length[150]',
            'password' => 'required|min_length[3]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', 'Username/email dan password wajib diisi.');
        }

        $login    = trim((string) $this->request->getPost('login'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByLogin($login);

        if (! $user || ! $userModel->verifyPassword($user, $password)) {
            return redirect()->back()->withInput()
                ->with('error', 'Username/email atau password salah.');
        }

        // Login berhasil → reset counter throttler untuk IP ini
        $throttler->remove($bucket);

        $userModel->touchLogin((int) $user['id']);

        session()->regenerate();
        session()->set([
            'admin_id'       => (int) $user['id'],
            'admin_name'     => $user['name'],
            'admin_username' => $user['username'],
            'admin_role'     => $user['role'],
        ]);

        return redirect()->to('/admin')->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login')->with('success', 'Anda telah logout.');
    }
}
