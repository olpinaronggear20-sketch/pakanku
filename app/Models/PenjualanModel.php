<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table            = 'penjualan';
    protected $primaryKey       = 'no_nota';
    protected $useAutoIncrement = false;   // kunci utama berupa kode (VARCHAR)
    protected $returnType       = 'array';
    protected $allowedFields    = ['no_nota', 'tanggal', 'id_pelanggan', 'id_karyawan'];
}
