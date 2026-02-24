<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();

        /* ================= KPI ================= */

        $stats['total_pendapatan'] = $db->table('transaksi')
            ->selectSum('total_bayar')
            ->get()
            ->getRow()
            ->total_bayar ?? 0;

        $stats['total_transaksi'] = $db->table('transaksi')
            ->countAllResults();

        $stats['new_members'] = $db->table('members')
            ->countAllResults();

        $stats['low_stock'] = $db->table('inventory')
            ->where('stock <= threshold')
            ->countAllResults();

        /* ================= CHART ================= */

        $chartData = $db->table('transaksi')
            ->select("DATE(created_at) AS tanggal, SUM(total_bayar) AS total")
            ->groupBy('DATE(created_at)')
            ->orderBy('tanggal', 'ASC')
            ->get()
            ->getResultArray();

        $chartTanggal = array_column($chartData, 'tanggal');
        $chartTotal   = array_column($chartData, 'total');

        /* ================= RECENT TRANSACTIONS ================= */
       
        $recent_transactions = $db->table('transaksi t')
            ->select("
                t.transaksi_id,
                t.created_at,
                t.total_bayar,
                GROUP_CONCAT(l.nama_layanan SEPARATOR ', ') AS nama_layanan,
                MAX(m.name) AS member_name
            ")
            ->join('members m', 'm.member_id = t.member_id', 'left')
            ->join('transaksi_detail td', 'td.transaksi_id = t.transaksi_id')
            ->join('layanan l', 'l.layanan_id = td.layanan_id')
            ->groupBy('t.transaksi_id')
            ->orderBy('t.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();



        /* ================= INVENTORY SUMMARY ================= */

        $inventory_summary = $db->table('inventory')
            ->orderBy('stock', 'ASC')
            ->limit(5)
            ->get()
            ->getResultArray();

        return view('dashboard_view', [
            'pageTitle'            => 'Dashboard',
            'pageLink'             => 'dashboard',
            'stats'                => $stats,
            'chartTanggal'         => $chartTanggal,
            'chartTotal'           => $chartTotal,
            'recent_transactions'  => $recent_transactions,
            'inventory_summary'    => $inventory_summary,
            'role'                 => session()->get('role'),
            'username'             => session()->get('username')
        ]);
    }
}
