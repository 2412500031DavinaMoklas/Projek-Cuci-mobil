<?php

namespace App\Controllers;

use App\Models\LayananModel;
use App\Models\TransaksiModel;
use App\Models\TransactionDetailModel;

class Transaksi extends BaseController
{
    public function index()
    {
        return view('transaksi/index', [
            'username' => session()->get('username'),
            'role'     => session()->get('role'),
            'layanan'  => (new LayananModel())->findAll()
        ]);
    }

    public function store()
    {
    $db = \Config\Database::connect();

    // =============================
    // 1. AMBIL DATA POST
    // =============================
    $servicesJson = $this->request->getPost('services');
    $totalBayar   = (int) $this->request->getPost('total_bayar');
    $namaPelanggan = $this->request->getPost('nama_pelanggan') ?: 'Guest';

    // =============================
    // 2. VALIDASI
    // =============================
    if (!$servicesJson || $totalBayar <= 0) {
        return redirect()->back()->with('error', 'Pilih layanan terlebih dahulu');
    }

    // =============================
    // 3. DECODE SERVICES (INI KUNCI)
    // =============================
    $services = json_decode($servicesJson, true);

    if (!is_array($services) || count($services) === 0) {
        return redirect()->back()->with('error', 'Data layanan tidak valid');
    }

    // =============================
    // 4. INSERT TRANSAKSI (HEADER)
    // =============================
    $transaksiData = [
        'nama_pelanggan' => $namaPelanggan,
        'total_bayar'    => $totalBayar,
        'user_id'        => session('user_id'),
        'created_at'     => date('Y-m-d H:i:s') // ⬅️ WAJIB
    ];

    $db->table('transaksi')->insert($transaksiData);

    // =============================
    // 5. AMBIL ID TRANSAKSI
    // =============================
    $transaksiId = $db->insertID();

    // =============================
    // 6. INSERT TRANSAKSI DETAIL
    // =============================
    foreach ($services as $s) {
        $db->table('transaksi_detail')->insert([
            'transaksi_id' => $transaksiId,
            'layanan_id'   => $s['layanan_id'],
            'harga'        => $s['harga'],
            'created_at'   => date('Y-m-d H:i:s')
        ]);
    }

    // =============================
    // 7. REDIRECT
    // =============================
    return redirect()->to('/dashboard')
        ->with('success', 'Transaksi berhasil disimpan');
    }
}