<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            if (session()->get('role') == 'owner') {
                return redirect()->to(site_url('dashboard'));
            } else {
                return redirect()->to(site_url('transaksi'));
            }
        }
        return view('login_view');
    }
     
    public function process()
    {
        // Retrieve input, cast to string to handle nulls, and trim whitespace
        $username = trim((string) $this->request->getPost('username'));
        $password = trim((string) $this->request->getPost('password'));

        // Hardcoded users for demonstration (no database needed)
        // Anda bisa menambahkan user lain di sini.
        $users = [
            'owner' => ['id' => 1, 'username' => 'owner', 'password' => 'owner123', 'role' => 'owner'],
            'admin' => ['id' => 2, 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
        ];

        // Check if user exists and password matches from the hardcoded array
        if (isset($users[$username]) && $users[$username]['password'] === $password) {
            $user = $users[$username];

            session()->set('logged_in', true);
            session()->set('username', $user['username']);
            session()->set('role', $user['role']);
            session()->set('user_id', $user['id']);

            if ($user['role'] === 'owner') {
                return redirect()->to(site_url('dashboard'));
            }

            return redirect()->to(site_url('transaksi'));
        }

        session()->setFlashdata('error', 'Username atau password salah');
        return redirect()->back()->withInput();
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }
}