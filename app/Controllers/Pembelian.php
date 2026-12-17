<?php

namespace App\Controllers;

class Pembelian extends BaseTransaksi
{
    protected array $c = [
        'title'      => 'Pembelian',
        'icon'       => 'bi-bag-plus',
        'route'      => 'pembelian',
        'table'      => 'pembelian',
        'detail'     => 'detail_pembelian',
        'pk'         => 'no_pembelian',
        'prefix'     => 'B',
        'price'      => 'harga_beli',
        'partyTable' => 'supplier',
        'partyPk'    => 'id_supplier',
        'partyName'  => 'nama_supplier',
        'partyLabel' => 'Supplier',
        'sign'       => 1,
        'kodeLabel'  => 'No. Pembelian',
    ];
}
