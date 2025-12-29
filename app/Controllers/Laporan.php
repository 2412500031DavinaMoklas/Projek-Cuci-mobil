<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Laporan extends BaseController
{
    public function index()
    {
        $session = session();
        if ($session->get('role') !== 'owner') {
            return redirect()->to('/dashboard');
        }

        $db = \Config\Database::connect();

        $start = $this->request->getGet('start_date');
        $end   = $this->request->getGet('end_date');

        $builder = $db->table('transaksi');

        if ($start && $end) {
            $builder->where('DATE(created_at) >=', $start)
                    ->where('DATE(created_at) <=', $end);
        }

        $transaksi = $builder
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('owner/laporan_view', [
            'role'      => $session->get('role'),
            'username'  => $session->get('username'),
            'transaksi' => $transaksi
        ]);
    }
}
