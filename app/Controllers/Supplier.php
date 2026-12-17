<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class Supplier extends BaseCrud
{
    protected string $modelClass = SupplierModel::class;
    protected string $title      = 'Supplier';
    protected string $icon       = 'bi-truck';
    protected string $route      = 'supplier';
    protected string $pk         = 'id_supplier';
    protected string $prefix     = 'S';

    protected array $fields = [
        ['name' => 'nama_supplier', 'label' => 'Nama Supplier', 'type' => 'text'],
        ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'max' => 200, 'required' => false],
        ['name' => 'no_telp', 'label' => 'No. Telepon', 'type' => 'text', 'max' => 15, 'required' => false],
    ];
}
