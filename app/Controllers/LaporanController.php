<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class LaporanController extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();

        $start = $this->request->getGet('start_date');
        $end   = $this->request->getGet('end_date');

        $builder = $db->table('transaksi t')
            ->select([
                't.transaksi_id',
                't.created_at',
                't.nama_pelanggan',
                't.total_bayar',
                "GROUP_CONCAT(l.nama_layanan SEPARATOR ', ') AS nama_layanan"
            ])
            ->join('transaksi_detail td', 'td.transaksi_id = t.transaksi_id')
            ->join('layanan l', 'l.layanan_id = td.layanan_id')
            ->groupBy('t.transaksi_id')
            ->orderBy('t.created_at', 'DESC');

        if ($start && $end) {
            $builder->where('DATE(t.created_at) >=', $start)
                    ->where('DATE(t.created_at) <=', $end);
        }

        $data['transaksi'] = $builder->get()->getResultArray();

        return view('owner/laporan_view', [
            'pageTitle' => 'Laporan',
            'pageLink'  => 'owner/laporan',
            'transaksi' => $data['transaksi'],
            'role'      => session('role'),
            'username'  => session('username')
        ]);
    }
}
