<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table            = 'pelanggan';
    protected $primaryKey       = 'id_pelanggan';
    protected $useAutoIncrement = false;   // kunci utama berupa kode (VARCHAR)
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_pelanggan', 'nama_pelanggan', 'alamat', 'no_hp'];
}
