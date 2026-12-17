<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori';
    protected $primaryKey       = 'id_kategori';
    protected $useAutoIncrement = false;   // kunci utama berupa kode (VARCHAR)
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_kategori', 'nama_kategori'];
}
