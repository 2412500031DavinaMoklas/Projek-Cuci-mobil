<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class TransaksiController extends BaseController
{
    public function store()
    {
        $db = \Config\Database::connect();

        /* ================= AMBIL DATA ================= */

        $services = json_decode($this->request->getPost('services'), true);
        $total    = (int) $this->request->getPost('total');

        $memberId      = $this->request->getPost('member_id');
        $namaPelanggan = $this->request->getPost('nama_pelanggan');

        // DEFAULT GUEST
        if (empty($namaPelanggan)) {
            $namaPelanggan = 'Guest';
        }

        // VALIDASI SERVICE
        if (empty($services) || $total <= 0) {
            return redirect()->back()->with('error', 'Transaksi tidak valid');
        }

        /* ================= INSERT TRANSAKSI ================= */

        $transaksiData = [
            'nama_pelanggan' => $namaPelanggan,
            'total_bayar'    => $total,
            'user_id'        => session()->get('user_id'),
            'member_id'      => !empty($memberId) ? $memberId : null,
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        $db->table('transaksi')->insert($transaksiData);
        $transaksiId = $db->insertID();

        /* ================= INSERT DETAIL ================= */

        foreach ($services as $s) {
            $db->table('transaksi_detail')->insert([
                'transaksi_id' => $transaksiId,
                'layanan_id'   => $s['id'],
                'total_bayar'  => $s['harga'],
            ]);
        }

        /* ================= UPDATE MEMBER ================= */

        if (!empty($memberId)) {
            $db->table('members')
                ->where('member_id', $memberId)
                ->set('visit', 'visit + 1', false)
                ->set('point', 'point + 10', false)
                ->update();
        }

        return redirect()->to('/transaksi')->with('success', 'Transaksi berhasil');
    }
}
