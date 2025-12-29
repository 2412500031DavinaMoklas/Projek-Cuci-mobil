<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 🔐 Cek login
        if (! session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        // 🔎 Cek role
        $userRole = session()->get('role');

        if ($arguments && ! in_array($userRole, $arguments)) {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Akses ditolak. Anda tidak memiliki izin.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak digunakan
    }
}
