<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card-box">
    <div class="toolbar">
        <h5 class="m-0 fw-bold">Riwayat <?= $c['title'] ?></h5>
        <a href="<?= base_url($c['route'] . '/create') ?>" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> <?= $c['title'] ?> Baru</a>
    </div>

    <form method="get" action="<?= base_url($c['route']) ?>" class="filter-panel">
        <div class="fp-field fp-grow">
            <label>Pencarian</label>
            <div class="search"><i class="bi bi-search"></i>
                <input type="search" name="q" value="<?= esc($filter['q']) ?>" class="form-control" placeholder="No. transaksi, <?= strtolower($c['partyLabel']) ?>, petugas...">
            </div>
        </div>
        <div class="fp-field"><label>Dari tanggal</label><input type="date" name="dari" value="<?= esc($filter['dari']) ?>" class="form-control"></div>
        <div class="fp-field"><label>Sampai tanggal</label><input type="date" name="sampai" value="<?= esc($filter['sampai']) ?>" class="form-control"></div>
        <div class="fp-field">
            <label><?= $c['partyLabel'] ?></label>
            <select name="pihak" class="form-select">
                <option value="">Semua</option>
                <?php foreach ($pihakList as $p) : ?>
                    <option value="<?= esc($p[$c['partyPk']]) ?>" <?= $filter['pihak'] === $p[$c['partyPk']] ? 'selected' : '' ?>><?= esc($p[$c['partyName']]) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="fp-field">
            <label>Petugas</label>
            <select name="petugas" class="form-select">
                <option value="">Semua</option>
                <?php foreach ($karyawan as $k) : ?>
                    <option value="<?= esc($k['id_karyawan']) ?>" <?= $filter['petugas'] === $k['id_karyawan'] ? 'selected' : '' ?>><?= esc($k['nama_karyawan']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="fp-actions">
            <button class="btn btn-brand"><i class="bi bi-funnel me-1"></i> Terapkan</button>
            <?php if (array_filter($filter)) : ?><a href="<?= base_url($c['route']) ?>" class="btn btn-light">Reset</a><?php endif ?>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead><tr>
                <th><?= $c['kodeLabel'] ?></th><th>Tanggal</th><th><?= $c['partyLabel'] ?></th><th>Petugas</th>
                <th class="text-center">Item</th><th class="text-end">Total</th><th class="text-end" style="width:110px">Aksi</th>
            </tr></thead>
            <tbody>
            <?php foreach ($rows as $r) : ?>
                <tr>
                    <td><a class="code" href="<?= base_url($c['route'] . '/show/' . $r['kode']) ?>"><?= esc($r['kode']) ?></a></td>
                    <td><?= tgl($r['tanggal']) ?></td>
                    <td><?= esc($r['pihak']) ?></td>
                    <td><?= esc($r['nama_karyawan']) ?></td>
                    <td class="text-center"><span class="pill"><?= $r['item'] ?></span></td>
                    <td class="text-end fw-semibold"><?= rupiah($r['total']) ?></td>
                    <td class="text-end">
                        <a href="<?= base_url($c['route'] . '/show/' . $r['kode']) ?>" class="btn btn-icon btn-soft-blue" title="Detail"><i class="bi bi-eye"></i></a>
                        <form method="post" action="<?= base_url($c['route'] . '/delete/' . $r['kode']) ?>" class="d-inline form-delete" data-name="<?= esc($r['kode']) ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-icon btn-soft-red" title="Hapus"><i class="bi bi-trash3"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (! $rows) : ?><tr><td colspan="7" class="empty"><i class="bi bi-inbox"></i><br><?= array_filter($filter) ? 'Tidak ada transaksi yang cocok dengan filter.' : 'Belum ada transaksi.' ?></td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
    <div class="table-foot d-flex justify-content-between flex-wrap gap-2"><span><?= count($rows) ?> transaksi · menghapus transaksi akan mengembalikan stok</span><strong>Total: <?= rupiah($totalSemua) ?></strong></div>
</div>
<?= $this->endSection() ?>
