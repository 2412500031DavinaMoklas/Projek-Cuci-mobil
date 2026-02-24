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

   
   
   
    public function receipt($id)
    {
        $transaksi = (new TransaksiModel())->find($id);
        if (!$transaksi) {
            return redirect()->to('/transaksi')->with('error', 'Transaksi tidak ditemukan');
        }

        $details = (new TransactionDetailModel())->where('transaksi_id', $id)->findAll();

        return view('transaksi/receipt', [
            'transaksi' => $transaksi,
            'details'   => $details
        ]);
    }
}