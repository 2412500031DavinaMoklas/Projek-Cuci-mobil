<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $session = session();

        /* ================= KPI ================= */
        $stats = [
            'total_pendapatan' => $db->table('transaksi')->selectSum('total_bayar')->get()->getRow()->total_bayar ?? 0,
            'total_transaksi'  => $db->table('transaksi')->countAllResults(),
            'new_members'      => $db->table('members')->countAllResults(),
            'low_stock'        => $db->table('inventory')->where('stock <= threshold')->countAllResults()
        ];

        /* ================= CHART ================= */
        $chartQuery = $db->query("
            SELECT DATE(created_at) AS tanggal, SUM(total_bayar) AS total
            FROM transaksi
            GROUP BY DATE(created_at)
            ORDER BY tanggal ASC
        ")->getResultArray();

        $chartTanggal = [];
        $chartTotal   = [];

        foreach ($chartQuery as $row) {
            $chartTanggal[] = date('d M', strtotime($row['tanggal']));
            $chartTotal[]   = (int) $row['total'];
        }

        /* ================= INVENTORY ================= */
        $inventory_summary = $db->table('inventory')
            ->select('name, stock, unit, threshold')
            ->orderBy('stock', 'ASC')
            ->limit(5)
            ->get()
            ->getResultArray();

        /* ================= RECENT TRANSACTIONS ================= */
        $recent_transactions = $db->table('transaksi t')
            ->select('
                t.created_at,
                t.total_bayar,
                GROUP_CONCAT(l.nama_layanan SEPARATOR ", ") AS nama_layanan
            ')
            ->join('transaksi_detail td', 'td.transaksi_id = t.transaksi_id')
            ->join('layanan l', 'l.layanan_id = td.layanan_id')
            ->groupBy('t.transaksi_id')
            ->orderBy('t.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        /* ================= VIEW ================= */


        return view('dashboard_view', [
            'pageTitle'           => 'Dashboard',
            'pageLink'            => 'dashboard',
            'username'            => $session->get('username'),
            'role'                => $session->get('role'),
            'stats'               => $stats,
            'chartTanggal'        => $chartTanggal,
            'chartTotal'          => $chartTotal,
            'inventory_summary'   => $inventory_summary,
            'recent_transactions' => $recent_transactions
        ]);
    }
}
