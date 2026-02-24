<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi'; // ⬅️ PENTING
    protected $primaryKey       = 'transaksi_id';
    protected $allowedFields    = [
        'tanggal',
        'nama_pelanggan',
        'total_bayar',
        'user_id',
        'member_id',
        'created_at',
        'discount_percent',
        'metode_bayar',
        'cash_received',
        'status_bayar'
    ];
    protected $useTimestamps = false;
}
