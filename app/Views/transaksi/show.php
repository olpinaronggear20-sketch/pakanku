<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-xl-9">
        <div class="card-box nota" id="nota">
            <div class="nota-head">
                <div>
                    <div class="brand-text">Pakan<b>Ku</b></div>
                    <small class="text-muted">Toko Pakan Ternak</small>
                </div>
                <div class="text-end">
                    <div class="nota-title"><?= strtoupper($c['title']) ?></div>
                    <span class="code"><?= esc($row['kode']) ?></span>
                </div>
            </div>

            <div class="row g-3 my-3">
                <div class="col-sm-4"><div class="meta"><small><?= $c['partyLabel'] ?></small><strong><?= esc($row['pihak']) ?></strong><span><?= esc($row['alamat']) ?></span></div></div>
                <div class="col-sm-4"><div class="meta"><small>Tanggal</small><strong><?= tgl($row['tanggal']) ?></strong></div></div>
                <div class="col-sm-4"><div class="meta"><small>Petugas</small><strong><?= esc($row['nama_karyawan']) ?></strong></div></div>
            </div>

            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead><tr><th>#</th><th>Barang</th><th>Satuan</th><th class="text-center">Jumlah</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                    <?php $total = 0; foreach ($items as $i => $it) : $sub = $it['jumlah'] * $it['harga']; $total += $sub; ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><div class="fw-semibold"><?= esc($it['nama_barang']) ?></div><small class="text-muted"><?= esc($it['kode_barang']) ?></small></td>
                            <td><?= esc($it['satuan']) ?></td>
                            <td class="text-center"><?= $it['jumlah'] ?></td>
                            <td class="text-end"><?= rupiah($it['harga']) ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($sub) ?></td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="total-bar"><span>Total</span><strong><?= rupiah($total) ?></strong></div>
        </div>

        <div class="form-actions no-print">
            <a href="<?= base_url($c['route']) ?>" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <button class="btn btn-brand" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak</button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
