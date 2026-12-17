<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table            = 'barang';
    protected $primaryKey       = 'kode_barang';
    protected $useAutoIncrement = false;   // kunci utama berupa kode (VARCHAR)
    protected $returnType       = 'array';
    protected $allowedFields    = ['kode_barang', 'nama_barang', 'satuan', 'harga_jual', 'stok', 'id_kategori', 'id_supplier'];
}
