<?php

namespace App\Controllers;

use App\Models\BarangModel;

class Barang extends BaseCrud
{
    protected string $modelClass = BarangModel::class;
    protected string $title      = 'Barang';
    protected string $icon       = 'bi-box-seam';
    protected string $route      = 'barang';
    protected string $pk         = 'kode_barang';
    protected string $prefix     = 'P';

    protected array $fields = [
        ['name' => 'nama_barang', 'label' => 'Nama Barang', 'type' => 'text'],
        ['name' => 'id_kategori', 'label' => 'Kategori', 'type' => 'select', 'show' => 'nama_kategori'],
        ['name' => 'id_supplier', 'label' => 'Supplier', 'type' => 'select', 'show' => 'nama_supplier'],
        ['name' => 'satuan', 'label' => 'Satuan', 'type' => 'text', 'max' => 20, 'placeholder' => 'contoh: Sak 50kg'],
        ['name' => 'harga_jual', 'label' => 'Harga Jual', 'type' => 'money'],
        ['name' => 'stok', 'label' => 'Stok', 'type' => 'stok'],
    ];

    protected function query()
    {
        return $this->model
            ->select('barang.*, kategori.nama_kategori, supplier.nama_supplier')
            ->join('kategori', 'kategori.id_kategori = barang.id_kategori', 'left')
            ->join('supplier', 'supplier.id_supplier = barang.id_supplier', 'left');
    }

    protected function searchColumns(): array
    {
        return ['barang.kode_barang', 'barang.nama_barang', 'barang.satuan', 'kategori.nama_kategori', 'supplier.nama_supplier'];
    }

    protected function extraFilters(): array
    {
        return ['stok' => ['label' => 'Semua stok', 'options' => [
            'habis'   => 'Habis (0)',
            'menipis' => 'Menipis (≤ 20)',
            'aman'    => 'Aman (> 20)',
        ]]];
    }

    protected function applyExtraFilter($builder, string $name, string $value): void
    {
        if ($name === 'stok') {
            match ($value) {
                'habis'   => $builder->where('barang.stok <=', 0),
                'menipis' => $builder->where('barang.stok >', 0)->where('barang.stok <=', 20),
                'aman'    => $builder->where('barang.stok >', 20),
                default   => null,
            };
        }
    }

    protected function options(): array
    {
        return [
            'id_kategori' => $this->pairs('kategori', 'id_kategori', 'nama_kategori'),
            'id_supplier' => $this->pairs('supplier', 'id_supplier', 'nama_supplier'),
        ];
    }

    protected function collect(): array
    {
        $d         = parent::collect();
        $d['stok'] = (int) $d['stok'];

        return $d;
    }

    protected function rules(): array
    {
        $r         = parent::rules();
        $r['stok'] = ['label' => 'Stok', 'rules' => 'required|integer|greater_than_equal_to[0]'];

        return $r;
    }
}
