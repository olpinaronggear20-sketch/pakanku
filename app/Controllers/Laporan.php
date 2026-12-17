<?php

namespace App\Controllers;

/**
 * Laporan penjualan per periode dengan filter, rekap per barang, grafik, cetak, dan export CSV (Excel).
 */
class Laporan extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    /** Ambil nilai filter dari query string (default: awal bulan s/d hari ini) */
    private function filters(): array
    {
        $g = $this->request;

        return [
            'dari'      => (string) ($g->getGet('dari') ?: date('Y-m-01')),
            'sampai'    => (string) ($g->getGet('sampai') ?: date('Y-m-d')),
            'pelanggan' => (string) $g->getGet('pelanggan'),
            'petugas'   => (string) $g->getGet('petugas'),
            'kategori'  => (string) $g->getGet('kategori'),
        ];
    }

    /** Bangun klausa WHERE + parameter */
    private function where(array $f): array
    {
        $w = ['p.tanggal BETWEEN ? AND ?'];
        $b = [$f['dari'], $f['sampai']];
        if ($f['pelanggan'] !== '') {
            $w[] = 'p.id_pelanggan = ?';
            $b[] = $f['pelanggan'];
        }
        if ($f['petugas'] !== '') {
            $w[] = 'p.id_karyawan = ?';
            $b[] = $f['petugas'];
        }
        if ($f['kategori'] !== '') {
            $w[] = 'b.id_kategori = ?';
            $b[] = $f['kategori'];
        }

        return ['WHERE ' . implode(' AND ', $w), $b];
    }

    private const FROM = '
        FROM penjualan p
        JOIN detail_penjualan d ON d.no_nota = p.no_nota
        JOIN barang b           ON b.kode_barang = d.kode_barang
        JOIN pelanggan c        ON c.id_pelanggan = p.id_pelanggan
        JOIN karyawan k         ON k.id_karyawan = p.id_karyawan';

    private function perNota(array $f): array
    {
        [$where, $bind] = $this->where($f);

        return $this->db->query('
            SELECT p.no_nota, p.tanggal, c.nama_pelanggan, k.nama_karyawan,
                   SUM(d.jumlah) AS qty, SUM(d.jumlah * d.harga_satuan) AS total'
            . self::FROM . " {$where}
            GROUP BY p.no_nota, p.tanggal, c.nama_pelanggan, k.nama_karyawan
            ORDER BY p.tanggal DESC, p.no_nota DESC", $bind)->getResultArray();
    }

    private function perBarang(array $f): array
    {
        [$where, $bind] = $this->where($f);

        return $this->db->query('
            SELECT b.kode_barang, b.nama_barang, b.satuan,
                   SUM(d.jumlah) AS qty, SUM(d.jumlah * d.harga_satuan) AS total'
            . self::FROM . " {$where}
            GROUP BY b.kode_barang, b.nama_barang, b.satuan
            ORDER BY total DESC", $bind)->getResultArray();
    }

    private function perHari(array $f): array
    {
        [$where, $bind] = $this->where($f);
        $map = [];
        foreach ($this->db->query('
            SELECT p.tanggal, SUM(d.jumlah * d.harga_satuan) AS total'
            . self::FROM . " {$where} GROUP BY p.tanggal", $bind)->getResultArray() as $r) {
            $map[$r['tanggal']] = (int) $r['total'];
        }

        // isi hari kosong dengan 0 bila rentang <= 62 hari
        $labels = $values = [];
        $t1 = strtotime($f['dari']);
        $t2 = strtotime($f['sampai']);
        if ($t1 && $t2 && $t2 >= $t1 && ($t2 - $t1) / 86400 <= 62) {
            for ($t = $t1; $t <= $t2; $t += 86400) {
                $d        = date('Y-m-d', $t);
                $labels[] = date('d/m', $t);
                $values[] = $map[$d] ?? 0;
            }
        } else {
            ksort($map);
            foreach ($map as $d => $v) {
                $labels[] = date('d/m', strtotime($d));
                $values[] = $v;
            }
        }

        return [$labels, $values];
    }

    public function index()
    {
        $f     = $this->filters();
        $nota  = $this->perNota($f);
        $total = array_sum(array_column($nota, 'total'));
        $qty   = array_sum(array_column($nota, 'qty'));
        [$labels, $values] = $this->perHari($f);

        return view('laporan/penjualan', [
            'pageTitle' => 'Laporan Penjualan',
            'pageSub'   => 'Periode ' . tgl($f['dari']) . ' - ' . tgl($f['sampai']),
            'f'         => $f,
            'nota'      => $nota,
            'barang'    => $this->perBarang($f),
            'sum'       => [
                'total' => $total,
                'nota'  => count($nota),
                'qty'   => $qty,
                'avg'   => count($nota) ? $total / count($nota) : 0,
            ],
            'labels'    => $labels,
            'values'    => $values,
            'pelanggan' => $this->db->table('pelanggan')->orderBy('nama_pelanggan')->get()->getResultArray(),
            'karyawan'  => $this->db->table('karyawan')->orderBy('nama_karyawan')->get()->getResultArray(),
            'kategori'  => $this->db->table('kategori')->orderBy('nama_kategori')->get()->getResultArray(),
        ]);
    }

    private function csv($handle, array $row): void
    {
        fputcsv($handle, $row, ';', '"', '\\');
    }

    /** Export CSV (dibuka di Excel) – rincian per barang per nota */
    public function export()
    {
        $f = $this->filters();
        [$where, $bind] = $this->where($f);

        $rows = $this->db->query('
            SELECT p.no_nota, p.tanggal, c.nama_pelanggan, k.nama_karyawan, b.kode_barang, b.nama_barang, b.satuan,
                   d.jumlah, d.harga_satuan, d.jumlah * d.harga_satuan AS subtotal'
            . self::FROM . " {$where} ORDER BY p.tanggal, p.no_nota, b.kode_barang", $bind)->getResultArray();

        $out = fopen('php://temp', 'r+');
        fwrite($out, "\xEF\xBB\xBF" . "sep=;\n");
        $this->csv($out, ['Laporan Penjualan PakanKu']);
        $this->csv($out, ['Periode', $f['dari'] . ' s/d ' . $f['sampai']]);
        $this->csv($out, []);
        $this->csv($out, ['No. Nota', 'Tanggal', 'Pelanggan', 'Petugas', 'Kode Barang', 'Nama Barang', 'Satuan', 'Jumlah', 'Harga Satuan', 'Subtotal']);
        $total = 0;
        foreach ($rows as $r) {
            $this->csv($out, array_values($r));
            $total += $r['subtotal'];
        }
        $this->csv($out, ['', '', '', '', '', '', '', '', 'TOTAL', $total]);
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-penjualan-' . $f['dari'] . '_' . $f['sampai'] . '.csv"')
            ->setBody($csv);
    }
}
