<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $qs = http_build_query(array_filter($f, static fn ($v) => $v !== '')); ?>

<form method="get" action="<?= base_url('laporan') ?>" class="card-box filter-panel mb-3 no-print">
    <div class="fp-field"><label>Dari tanggal</label><input type="date" name="dari" value="<?= esc($f['dari']) ?>" class="form-control"></div>
    <div class="fp-field"><label>Sampai tanggal</label><input type="date" name="sampai" value="<?= esc($f['sampai']) ?>" class="form-control"></div>
    <div class="fp-field">
        <label>Pelanggan</label>
        <select name="pelanggan" class="form-select">
            <option value="">Semua</option>
            <?php foreach ($pelanggan as $p) : ?><option value="<?= esc($p['id_pelanggan']) ?>" <?= $f['pelanggan'] === $p['id_pelanggan'] ? 'selected' : '' ?>><?= esc($p['nama_pelanggan']) ?></option><?php endforeach ?>
        </select>
    </div>
    <div class="fp-field">
        <label>Petugas</label>
        <select name="petugas" class="form-select">
            <option value="">Semua</option>
            <?php foreach ($karyawan as $k) : ?><option value="<?= esc($k['id_karyawan']) ?>" <?= $f['petugas'] === $k['id_karyawan'] ? 'selected' : '' ?>><?= esc($k['nama_karyawan']) ?></option><?php endforeach ?>
        </select>
    </div>
    <div class="fp-field">
        <label>Kategori</label>
        <select name="kategori" class="form-select">
            <option value="">Semua</option>
            <?php foreach ($kategori as $k) : ?><option value="<?= esc($k['id_kategori']) ?>" <?= $f['kategori'] === $k['id_kategori'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option><?php endforeach ?>
        </select>
    </div>
    <div class="fp-actions">
        <button class="btn btn-brand"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
        <a href="<?= base_url('laporan') ?>" class="btn btn-light">Reset</a>
    </div>
</form>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <div class="print-title">
        <h4 class="m-0 fw-bold">Laporan Penjualan</h4>
        <div class="text-muted">Periode <?= tgl($f['dari']) ?> s/d <?= tgl($f['sampai']) ?></div>
    </div>
    <div class="d-flex gap-2 no-print">
        <a href="<?= base_url('laporan/export?' . $qs) ?>" class="btn btn-soft-brand"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel (CSV)</a>
        <button class="btn btn-brand" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak</button>
    </div>
</div>

<div class="row g-3 mb-3">
    <?php foreach ([
        ['Total Penjualan', rupiah($sum['total']), 'bi-cash-stack', 'c-green'],
        ['Jumlah Nota', $sum['nota'], 'bi-receipt', 'c-blue'],
        ['Barang Terjual', number_format($sum['qty'], 0, ',', '.') . ' sak', 'bi-box-seam', 'c-amber'],
        ['Rata-rata / Nota', rupiah($sum['avg']), 'bi-calculator', 'c-violet'],
    ] as [$label, $val, $icon, $cls]) : ?>
        <div class="col-6 col-xl-3"><div class="stat <?= $cls ?>">
            <div class="stat-icon"><i class="bi <?= $icon ?>"></i></div>
            <div class="stat-label"><?= $label ?></div><div class="stat-value"><?= $val ?></div>
        </div></div>
    <?php endforeach ?>
</div>

<div class="card-box mb-3 no-break">
    <div class="card-head"><h5>Grafik Penjualan Harian</h5><span class="chip">Rupiah</span></div>
    <?php if (! $nota) : ?>
        <p class="text-muted text-center py-4 mb-0">Tidak ada data pada periode ini.</p>
    <?php else : ?>
        <canvas id="chartLap" height="90"></canvas>
    <?php endif ?>
</div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="card-box h-100">
            <div class="card-head"><h5>Rincian per Nota</h5><span class="chip"><?= count($nota) ?> nota</span></div>
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead><tr><th>No. Nota</th><th>Tanggal</th><th>Pelanggan</th><th>Petugas</th><th class="text-center">Qty</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($nota as $n) : ?>
                        <tr>
                            <td><a class="code" href="<?= base_url('penjualan/show/' . $n['no_nota']) ?>"><?= esc($n['no_nota']) ?></a></td>
                            <td><?= tgl($n['tanggal']) ?></td>
                            <td><?= esc($n['nama_pelanggan']) ?></td>
                            <td><?= esc($n['nama_karyawan']) ?></td>
                            <td class="text-center"><?= $n['qty'] ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($n['total']) ?></td>
                        </tr>
                    <?php endforeach ?>
                    <?php if (! $nota) : ?><tr><td colspan="6" class="empty"><i class="bi bi-inbox"></i><br>Tidak ada penjualan pada filter ini.</td></tr><?php endif ?>
                    </tbody>
                    <?php if ($nota) : ?>
                    <tfoot><tr class="tfoot-total"><td colspan="4" class="text-end">TOTAL</td><td class="text-center"><?= $sum['qty'] ?></td><td class="text-end"><?= rupiah($sum['total']) ?></td></tr></tfoot>
                    <?php endif ?>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card-box h-100">
            <div class="card-head"><h5>Rekap per Barang</h5><span class="chip"><?= count($barang) ?> barang</span></div>
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead><tr><th>Barang</th><th class="text-center">Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                    <?php foreach ($barang as $b) : ?>
                        <tr>
                            <td><div class="fw-semibold"><?= esc($b['nama_barang']) ?></div><small class="text-muted"><?= esc($b['kode_barang']) ?> · <?= esc($b['satuan']) ?></small></td>
                            <td class="text-center"><?= $b['qty'] ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($b['total']) ?></td>
                        </tr>
                    <?php endforeach ?>
                    <?php if (! $barang) : ?><tr><td colspan="3" class="empty">-</td></tr><?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($nota) : ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartLap'), {
    type: 'bar',
    data: { labels: <?= json_encode($labels) ?>, datasets: [{
        data: <?= json_encode($values) ?>, backgroundColor: 'rgba(16,185,129,.85)', borderRadius: 8, maxBarThickness: 38
    }]},
    options: {
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => 'Rp ' + c.parsed.y.toLocaleString('id-ID') } } },
        scales: { y: { beginAtZero: true, grid: { color: '#eef2f1' }, ticks: { callback: v => (v/1000000) + ' jt' } }, x: { grid: { display: false } } }
    }
});
</script>
<?php endif ?>
<?= $this->endSection() ?>
