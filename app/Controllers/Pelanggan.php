<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseCrud
{
    protected string $modelClass = PelangganModel::class;
    protected string $title      = 'Pelanggan';
    protected string $icon       = 'bi-people';
    protected string $route      = 'pelanggan';
    protected string $pk         = 'id_pelanggan';
    protected string $prefix     = 'C';

    protected array $fields = [
        ['name' => 'nama_pelanggan', 'label' => 'Nama Pelanggan', 'type' => 'text'],
        ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'max' => 200, 'required' => false],
        ['name' => 'no_hp', 'label' => 'No. HP', 'type' => 'text', 'max' => 15, 'required' => false],
    ];
}
