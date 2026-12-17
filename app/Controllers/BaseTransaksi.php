<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Logika bersama untuk Penjualan dan Pembelian (header + detail + update stok).
 */
abstract class BaseTransaksi extends BaseController
{
    /** Konfigurasi diisi oleh controller turunan */
    protected array $c = [];

    protected $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function index()
    {
        $c = $this->c;
        $g = $this->request;

        $q      = trim((string) $g->getGet('q'));
        $dari   = (string) $g->getGet('dari');
        $sampai = (string) $g->getGet('sampai');
        $pihak  = (string) $g->getGet('pihak');
        $petugas = (string) $g->getGet('petugas');

        $where = [];
        $bind  = [];
        if ($q !== '') {
            $where[] = "(t.{$c['pk']} LIKE ? OR p.{$c['partyName']} LIKE ? OR k.nama_karyawan LIKE ?)";
            array_push($bind, "%{$q}%", "%{$q}%", "%{$q}%");
        }
        if ($dari !== '') {
            $where[] = 't.tanggal >= ?';
            $bind[]  = $dari;
        }
        if ($sampai !== '') {
            $where[] = 't.tanggal <= ?';
            $bind[]  = $sampai;
        }
        if ($pihak !== '') {
            $where[] = "t.{$c['partyPk']} = ?";
            $bind[]  = $pihak;
        }
        if ($petugas !== '') {
            $where[] = 't.id_karyawan = ?';
            $bind[]  = $petugas;
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $rows = $this->db->query("
            SELECT t.{$c['pk']} AS kode, t.tanggal, p.{$c['partyName']} AS pihak, k.nama_karyawan,
                   COUNT(d.kode_barang) AS item,
                   COALESCE(SUM(d.jumlah * d.{$c['price']}), 0) AS total
            FROM {$c['table']} t
            LEFT JOIN {$c['partyTable']} p ON p.{$c['partyPk']} = t.{$c['partyPk']}
            LEFT JOIN karyawan k ON k.id_karyawan = t.id_karyawan
            LEFT JOIN {$c['detail']} d ON d.{$c['pk']} = t.{$c['pk']}
            {$whereSql}
            GROUP BY t.{$c['pk']}, t.tanggal, p.{$c['partyName']}, k.nama_karyawan
            ORDER BY t.tanggal DESC, t.{$c['pk']} DESC
        ", $bind)->getResultArray();

        return view('transaksi/index', [
            'pageTitle' => $c['title'],
            'pageSub'   => 'Riwayat ' . strtolower($c['title']),
            'c'         => $c,
            'rows'      => $rows,
            'filter'    => compact('q', 'dari', 'sampai', 'pihak', 'petugas'),
            'pihakList' => $this->db->table($c['partyTable'])->orderBy($c['partyName'])->get()->getResultArray(),
            'karyawan'  => $this->db->table('karyawan')->orderBy('nama_karyawan')->get()->getResultArray(),
            'totalSemua' => array_sum(array_column($rows, 'total')),
        ]);
    }

    public function create()
    {
        $c = $this->c;

        return view('transaksi/form', [
            'pageTitle' => $c['title'] . ' Baru', 'pageSub' => 'Stok akan diperbarui otomatis',
            'c'        => $c,
            'kode'     => $this->nextCode(),
            'pihak'    => $this->db->table($c['partyTable'])->orderBy($c['partyName'])->get()->getResultArray(),
            'karyawan' => $this->db->table('karyawan')->orderBy('nama_karyawan')->get()->getResultArray(),
            'barang'   => $this->db->table('barang')->orderBy('nama_barang')->get()->getResultArray(),
        ]);
    }

    public function store()
    {
        $c        = $this->c;
        $pihak    = $this->request->getPost($c['partyPk']);
        $karyawan = $this->request->getPost('id_karyawan');
        $tanggal  = $this->request->getPost('tanggal');
        $kode     = (array) $this->request->getPost('kode_barang');
        $jumlah   = (array) $this->request->getPost('jumlah');
        $harga    = (array) $this->request->getPost('harga');

        // gabungkan baris barang yang sama
        $items = [];
        foreach ($kode as $i => $kb) {
            $q = (int) ($jumlah[$i] ?? 0);
            if (! $kb || $q <= 0) {
                continue;
            }
            if (isset($items[$kb])) {
                $items[$kb]['jumlah'] += $q;
            } else {
                $items[$kb] = ['jumlah' => $q, 'harga' => (int) ($harga[$i] ?? 0)];
            }
        }

        if (! $pihak || ! $karyawan || ! $tanggal || ! $items) {
            return redirect()->back()->withInput()->with('error', 'Lengkapi pihak, karyawan, tanggal, dan minimal satu barang.');
        }

        $stokDb = [];
        foreach ($this->db->table('barang')->whereIn('kode_barang', array_keys($items))->get()->getResultArray() as $b) {
            $stokDb[$b['kode_barang']] = $b;
        }

        foreach ($items as $kb => &$it) {
            if (! isset($stokDb[$kb])) {
                return redirect()->back()->withInput()->with('error', "Barang {$kb} tidak ditemukan.");
            }
            if ($this->c['sign'] < 0) {
                // penjualan: harga dari master, stok harus cukup
                $it['harga'] = (int) $stokDb[$kb]['harga_jual'];
                if ($stokDb[$kb]['stok'] < $it['jumlah']) {
                    return redirect()->back()->withInput()->with('error',
                        "Stok {$stokDb[$kb]['nama_barang']} tidak cukup (tersisa {$stokDb[$kb]['stok']}).");
                }
            } elseif ($it['harga'] <= 0) {
                return redirect()->back()->withInput()->with('error', "Harga beli {$stokDb[$kb]['nama_barang']} harus diisi.");
            }
        }
        unset($it);

        $nomor = $this->nextCode();

        $this->db->transStart();
        $this->db->table($c['table'])->insert([
            $c['pk']        => $nomor,
            'tanggal'       => $tanggal,
            $c['partyPk']   => $pihak,
            'id_karyawan'   => $karyawan,
        ]);
        foreach ($items as $kb => $it) {
            $this->db->table($c['detail'])->insert([
                $c['pk']      => $nomor,
                'kode_barang' => $kb,
                'jumlah'      => $it['jumlah'],
                $c['price']   => $it['harga'],
            ]);
            $this->db->query('UPDATE barang SET stok = stok + ? WHERE kode_barang = ?', [$c['sign'] * $it['jumlah'], $kb]);
        }
        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Transaksi gagal disimpan.');
        }

        return redirect()->to("{$c['route']}/show/{$nomor}")->with('success', "{$c['title']} {$nomor} berhasil disimpan.");
    }

    public function show($id)
    {
        $c   = $this->c;
        $row = $this->db->query("
            SELECT t.{$c['pk']} AS kode, t.tanggal, p.{$c['partyName']} AS pihak, p.alamat, k.nama_karyawan
            FROM {$c['table']} t
            LEFT JOIN {$c['partyTable']} p ON p.{$c['partyPk']} = t.{$c['partyPk']}
            LEFT JOIN karyawan k ON k.id_karyawan = t.id_karyawan
            WHERE t.{$c['pk']} = ?", [$id])->getRowArray();
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }

        $items = $this->db->query("
            SELECT d.kode_barang, b.nama_barang, b.satuan, d.jumlah, d.{$c['price']} AS harga
            FROM {$c['detail']} d JOIN barang b ON b.kode_barang = d.kode_barang
            WHERE d.{$c['pk']} = ? ORDER BY d.kode_barang", [$id])->getResultArray();

        return view('transaksi/show', ['pageTitle' => 'Detail ' . $c['title'], 'pageSub' => $row['kode'], 'c' => $c, 'row' => $row, 'items' => $items]);
    }

    public function delete($id)
    {
        $c     = $this->c;
        $items = $this->db->table($c['detail'])->where($c['pk'], $id)->get()->getResultArray();

        // stok tidak boleh negatif ketika pembelian dibatalkan
        if ($c['sign'] > 0) {
            foreach ($items as $it) {
                $b = $this->db->table('barang')->where('kode_barang', $it['kode_barang'])->get()->getRowArray();
                if ($b && $b['stok'] < $it['jumlah']) {
                    return redirect()->to($c['route'])->with('error',
                        "Tidak bisa dihapus: stok {$b['nama_barang']} sudah terpakai (sisa {$b['stok']}).");
                }
            }
        }

        $this->db->transStart();
        foreach ($items as $it) {
            $this->db->query('UPDATE barang SET stok = stok - ? WHERE kode_barang = ?', [$c['sign'] * $it['jumlah'], $it['kode_barang']]);
        }
        $this->db->table($c['detail'])->where($c['pk'], $id)->delete();
        $this->db->table($c['table'])->where($c['pk'], $id)->delete();
        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            return redirect()->to($c['route'])->with('error', 'Data gagal dihapus.');
        }

        return redirect()->to($c['route'])->with('success', "{$c['title']} {$id} dihapus dan stok dikembalikan.");
    }

    protected function nextCode(): string
    {
        $c = $this->c;
        $p = $c['prefix'] . date('Ymd');
        $n = (int) $this->db->query("SELECT COUNT(*) AS n FROM {$c['table']} WHERE {$c['pk']} LIKE ?", [$p . '%'])->getRow()->n;

        return $p . str_pad((string) ($n + 1), 3, '0', STR_PAD_LEFT);
    }
}
