<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends BaseCrud
{
    protected string $modelClass = KategoriModel::class;
    protected string $title      = 'Kategori';
    protected string $icon       = 'bi-tags';
    protected string $route      = 'kategori';
    protected string $pk         = 'id_kategori';
    protected string $prefix     = 'KT';

    protected array $fields = [
        ['name' => 'nama_kategori', 'label' => 'Nama Kategori', 'type' => 'text', 'max' => 50],
    ];
}
