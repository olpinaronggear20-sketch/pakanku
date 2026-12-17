<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPenjualanModel extends Model
{
    protected $table            = 'detail_penjualan';
    protected $primaryKey       = 'no_nota';
    protected $useAutoIncrement = false;   // kunci utama berupa kode (VARCHAR)
    protected $returnType       = 'array';
    protected $allowedFields    = ['no_nota', 'kode_barang', 'jumlah', 'harga_satuan'];
}
