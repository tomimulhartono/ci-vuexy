<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    private const MAX_ATTEMPTS = 5;

    private const LOCK_SECONDS = 60;

    public function login(): string|RedirectResponse
    {
        if (session('id')) {
            return redirect()->to(site_url('home'));
        }

        if (! $this->request->is('post')) {
            return view('login');
        }

        $rules = [
            'txt_username' => 'required|max_length[100]',
            'txt_passwd' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return view('login', ['alert' => 'Username / Password harus diisi.']);
        }

        $username = (string) $this->request->getPost('txt_username');
        $throttleKey = 'login_' . sha1(strtolower($username) . '|' . $this->request->getIPAddress());

        // Batasi percobaan login untuk mencegah brute force.
        if (! service('throttler')->check($throttleKey, self::MAX_ATTEMPTS, self::LOCK_SECONDS)) {
            return view('login', ['alert' => 'Terlalu banyak percobaan. Coba lagi dalam 1 menit.']);
        }

        $user = model(UserModel::class)->attempt($username, (string) $this->request->getPost('txt_passwd'));

        if ($user === null) {
            return view('login', ['alert' => 'Login tidak valid']);
        }

        // Cegah session fixation.
        session()->regenerate(true);
        session()->set([
            'id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
        ]);

        return redirect()->to(site_url('home'));
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(site_url('/'));
    }
}
