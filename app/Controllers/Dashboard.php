<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();

        $count = static fn (string $t) => (int) $db->table($t)->countAllResults();

        $omzetBulan = (int) $db->query("
            SELECT COALESCE(SUM(d.jumlah * d.harga_satuan),0) AS n
            FROM detail_penjualan d JOIN penjualan p ON p.no_nota = d.no_nota
            WHERE YEAR(p.tanggal) = YEAR(CURDATE()) AND MONTH(p.tanggal) = MONTH(CURDATE())")->getRow()->n;

        $belanjaBulan = (int) $db->query("
            SELECT COALESCE(SUM(d.jumlah * d.harga_beli),0) AS n
            FROM detail_pembelian d JOIN pembelian p ON p.no_pembelian = d.no_pembelian
            WHERE YEAR(p.tanggal) = YEAR(CURDATE()) AND MONTH(p.tanggal) = MONTH(CURDATE())")->getRow()->n;

        // omzet 7 hari terakhir (hari kosong diisi 0)
        $perHari = [];
        foreach ($db->query("
            SELECT p.tanggal, SUM(d.jumlah * d.harga_satuan) AS total
            FROM penjualan p JOIN detail_penjualan d ON d.no_nota = p.no_nota
            WHERE p.tanggal >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY p.tanggal")->getResultArray() as $r) {
            $perHari[$r['tanggal']] = (int) $r['total'];
        }
        $labels = $values = [];
        for ($i = 6; $i >= 0; $i--) {
            $d        = date('Y-m-d', strtotime("-{$i} day"));
            $labels[] = date('d/m', strtotime($d));
            $values[] = $perHari[$d] ?? 0;
        }

        return view('dashboard', [
            'pageTitle' => 'Dashboard',
            'pageSub'   => 'Ringkasan usaha pakan ternak Anda hari ini',
            'stat' => [
                'barang'    => $count('barang'),
                'pelanggan' => $count('pelanggan'),
                'supplier'  => $count('supplier'),
                'nota'      => $count('penjualan'),
                'omzet'     => $omzetBulan,
                'belanja'   => $belanjaBulan,
            ],
            'labels'   => $labels,
            'values'   => $values,
            'terlaris' => $db->query("
                SELECT b.nama_barang, SUM(d.jumlah) AS terjual
                FROM detail_penjualan d JOIN barang b ON b.kode_barang = d.kode_barang
                GROUP BY b.kode_barang, b.nama_barang ORDER BY terjual DESC LIMIT 5")->getResultArray(),
            'menipis'  => $db->query("
                SELECT kode_barang, nama_barang, satuan, stok FROM barang WHERE stok <= 20 ORDER BY stok LIMIT 6")->getResultArray(),
            'terbaru'  => $db->query("
                SELECT p.no_nota, p.tanggal, c.nama_pelanggan, SUM(d.jumlah * d.harga_satuan) AS total
                FROM penjualan p
                JOIN pelanggan c ON c.id_pelanggan = p.id_pelanggan
                JOIN detail_penjualan d ON d.no_nota = p.no_nota
                GROUP BY p.no_nota, p.tanggal, c.nama_pelanggan
                ORDER BY p.tanggal DESC, p.no_nota DESC LIMIT 5")->getResultArray(),
        ]);
    }
}
