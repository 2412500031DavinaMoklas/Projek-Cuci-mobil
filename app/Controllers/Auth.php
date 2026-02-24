<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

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

        // Validate username and password against database
        $user = $this->userModel->authenticate($username, $password);

        if ($user) {
            // Set session data
            session()->set('logged_in', true);
            session()->set('username', $user['username']);
            session()->set('role', $user['role']);
            session()->set('user_id', $user['id']);

            // Redirect based on role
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
