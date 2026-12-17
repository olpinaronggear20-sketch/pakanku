<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-3">
    <?php
    $cards = [
        ['Omzet Bulan Ini', rupiah($stat['omzet']), 'bi-graph-up-arrow', 'c-green'],
        ['Belanja Bulan Ini', rupiah($stat['belanja']), 'bi-bag-check', 'c-amber'],
        ['Jenis Barang', $stat['barang'], 'bi-box-seam', 'c-blue'],
        ['Total Nota Jual', $stat['nota'], 'bi-receipt', 'c-violet'],
    ];
    foreach ($cards as [$label, $val, $icon, $cls]) : ?>
        <div class="col-6 col-xl-3">
            <div class="stat <?= $cls ?>">
                <div class="stat-icon"><i class="bi <?= $icon ?>"></i></div>
                <div class="stat-label"><?= $label ?></div>
                <div class="stat-value"><?= $val ?></div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card-box h-100">
            <div class="card-head"><h5>Penjualan 7 Hari Terakhir</h5><span class="chip">Rupiah</span></div>
            <canvas id="chartJual" height="110"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-box h-100">
            <div class="card-head"><h5>Barang Terlaris</h5></div>
            <?php if (! $terlaris) : ?><p class="text-muted">Belum ada penjualan.</p><?php endif ?>
            <?php $max = max(array_column($terlaris, 'terjual') ?: [1]); ?>
            <?php foreach ($terlaris as $i => $t) : ?>
                <div class="rank">
                    <span class="rank-no"><?= $i + 1 ?></span>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between"><span class="fw-semibold"><?= esc($t['nama_barang']) ?></span><span class="text-muted small"><?= $t['terjual'] ?> sak</span></div>
                        <div class="progress"><div class="progress-bar" style="width: <?= round($t['terjual'] / $max * 100) ?>%"></div></div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card-box">
            <div class="card-head"><h5>Transaksi Terbaru</h5><a href="<?= base_url('penjualan') ?>" class="link-sm">Lihat semua</a></div>
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead><tr><th>No. Nota</th><th>Tanggal</th><th>Pelanggan</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($terbaru as $t) : ?>
                        <tr>
                            <td><a class="code" href="<?= base_url('penjualan/show/' . $t['no_nota']) ?>"><?= esc($t['no_nota']) ?></a></td>
                            <td><?= tgl($t['tanggal']) ?></td>
                            <td><?= esc($t['nama_pelanggan']) ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($t['total']) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-box">
            <div class="card-head"><h5><i class="bi bi-exclamation-triangle text-warning me-1"></i> Stok Menipis</h5><a href="<?= base_url('barang') ?>" class="link-sm">Kelola</a></div>
            <?php if (! $menipis) : ?><p class="text-muted mb-0">Semua stok aman 🎉</p><?php endif ?>
            <?php foreach ($menipis as $m) : ?>
                <div class="low">
                    <div><div class="fw-semibold"><?= esc($m['nama_barang']) ?></div><small class="text-muted"><?= esc($m['kode_barang']) ?> · <?= esc($m['satuan']) ?></small></div>
                    <span class="badge-stok <?= $m['stok'] <= 10 ? 'bad' : 'warn' ?>"><?= $m['stok'] ?></span>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('chartJual').getContext('2d');
const grad = ctx.createLinearGradient(0, 0, 0, 300);
grad.addColorStop(0, 'rgba(16,185,129,.35)');
grad.addColorStop(1, 'rgba(16,185,129,0)');
new Chart(ctx, {
    type: 'line',
    data: { labels: <?= json_encode($labels) ?>, datasets: [{
        data: <?= json_encode($values) ?>, borderColor: '#10b981', backgroundColor: grad, fill: true,
        tension: .4, borderWidth: 3, pointRadius: 4, pointBackgroundColor: '#fff', pointBorderColor: '#10b981', pointBorderWidth: 2
    }]},
    options: {
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => 'Rp ' + c.parsed.y.toLocaleString('id-ID') } } },
        scales: { y: { beginAtZero: true, grid: { color: '#eef2f1' }, ticks: { callback: v => (v/1000000) + ' jt' } }, x: { grid: { display: false } } }
    }
});
</script>
<?= $this->endSection() ?>
