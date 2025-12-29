<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionDetailModel extends Model
{
    protected $table = 'transaksi_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = ['transaksi_id', 'layanan_id', 'total_bayar'];
    protected $useTimestamps = false;
}