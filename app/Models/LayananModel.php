<?php

namespace App\Models;

use CodeIgniter\Model;

class LayananModel extends Model
{
    protected $table = 'layanan';
    protected $primaryKey = 'layanan_id';
    protected $allowedFields = ['nama_layanan', 'total_bayar', 'deskripsi'];
}