<?php

namespace App\Controllers;

use App\Models\KaryawanModel;

class Karyawan extends BaseCrud
{
    protected string $modelClass = KaryawanModel::class;
    protected string $title      = 'Karyawan';
    protected string $icon       = 'bi-person-badge';
    protected string $route      = 'karyawan';
    protected string $pk         = 'id_karyawan';
    protected string $prefix     = 'K';

    protected array $fields = [
        ['name' => 'nama_karyawan', 'label' => 'Nama Karyawan', 'type' => 'text'],
        ['name' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'max' => 50, 'required' => false],
    ];
}
