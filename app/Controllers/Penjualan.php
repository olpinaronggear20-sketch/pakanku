<?php

namespace App\Controllers;

class Penjualan extends BaseTransaksi
{
    protected array $c = [
        'title'      => 'Penjualan',
        'icon'       => 'bi-cart-check',
        'route'      => 'penjualan',
        'table'      => 'penjualan',
        'detail'     => 'detail_penjualan',
        'pk'         => 'no_nota',
        'prefix'     => 'N',
        'price'      => 'harga_satuan',
        'partyTable' => 'pelanggan',
        'partyPk'    => 'id_pelanggan',
        'partyName'  => 'nama_pelanggan',
        'partyLabel' => 'Pelanggan',
        'sign'       => -1,
        'kodeLabel'  => 'No. Nota',
    ];
}
