<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $isJual = $c['sign'] < 0; ?>
<form method="post" action="<?= base_url($c['route'] . '/store') ?>" id="trxForm">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card-box h-100">
                <div class="card-head"><h5><i class="bi <?= $c['icon'] ?> me-2 text-brand"></i>Data <?= $c['title'] ?></h5></div>
                <div class="mb-3">
                    <label class="form-label"><?= $c['kodeLabel'] ?></label>
                    <input class="form-control" value="<?= esc($kode) ?>" disabled>
                    <div class="form-text">Nomor dibuat otomatis saat disimpan.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= old('tanggal', date('Y-m-d')) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?= $c['partyLabel'] ?></label>
                    <select name="<?= $c['partyPk'] ?>" class="form-select" required>
                        <option value="">- Pilih <?= $c['partyLabel'] ?> -</option>
                        <?php foreach ($pihak as $p) : ?>
                            <option value="<?= esc($p[$c['partyPk']]) ?>" <?= old($c['partyPk']) === $p[$c['partyPk']] ? 'selected' : '' ?>><?= esc($p[$c['partyName']]) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="mb-0">
                    <label class="form-label">Petugas</label>
                    <select name="id_karyawan" class="form-select" required>
                        <option value="">- Pilih Karyawan -</option>
                        <?php foreach ($karyawan as $k) : ?>
                            <option value="<?= esc($k['id_karyawan']) ?>" <?= old('id_karyawan') === $k['id_karyawan'] ? 'selected' : '' ?>><?= esc($k['nama_karyawan']) ?> (<?= esc($k['jabatan']) ?>)</option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-box h-100">
                <div class="card-head"><h5>Daftar Barang</h5>
                    <button type="button" class="btn btn-soft-brand btn-sm" id="addRow"><i class="bi bi-plus-lg me-1"></i> Tambah Baris</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead><tr>
                            <th style="min-width:210px">Barang</th>
                            <?php if ($isJual) : ?><th class="text-center">Stok</th><?php endif ?>
                            <th style="width:90px">Jumlah</th>
                            <th style="width:150px">Harga</th>
                            <th class="text-end" style="width:140px">Subtotal</th><th style="width:44px"></th>
                        </tr></thead>
                        <tbody id="rows"></tbody>
                    </table>
                </div>
                <div class="total-bar">
                    <span>Total <?= $c['title'] ?></span>
                    <strong id="grand">Rp 0</strong>
                </div>
                <div class="form-actions">
                    <a href="<?= base_url($c['route']) ?>" class="btn btn-light">Batal</a>
                    <button class="btn btn-brand"><i class="bi bi-check2-circle me-1"></i> Simpan <?= $c['title'] ?></button>
                </div>
            </div>
        </div>
    </div>
</form>

<template id="rowTpl">
    <tr>
        <td>
            <select name="kode_barang[]" class="form-select form-select-sm sel-barang">
                <option value="">- Pilih barang -</option>
                <?php foreach ($barang as $b) : ?>
                    <option value="<?= esc($b['kode_barang']) ?>" data-harga="<?= $b['harga_jual'] ?>" data-stok="<?= $b['stok'] ?>"><?= esc($b['nama_barang']) ?> · <?= esc($b['satuan']) ?></option>
                <?php endforeach ?>
            </select>
        </td>
        <?php if ($isJual) : ?><td class="text-center"><span class="badge-stok ok stok-view">-</span></td><?php endif ?>
        <td><input type="number" min="1" name="jumlah[]" class="form-control form-control-sm inp-qty" value="1"></td>
        <td><input type="number" min="0" name="harga[]" class="form-control form-control-sm inp-harga" value="0" <?= $isJual ? 'readonly' : '' ?>></td>
        <td class="text-end fw-semibold sub">Rp 0</td>
        <td><button type="button" class="btn btn-icon btn-soft-red btn-sm del-row"><i class="bi bi-x-lg"></i></button></td>
    </tr>
</template>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const IS_JUAL = <?= $isJual ? 'true' : 'false' ?>;
const rows = document.getElementById('rows');
const fmt = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

function recalc() {
    let total = 0;
    rows.querySelectorAll('tr').forEach(tr => {
        const q = +tr.querySelector('.inp-qty').value || 0;
        const h = +tr.querySelector('.inp-harga').value || 0;
        tr.querySelector('.sub').textContent = fmt(q * h);
        total += q * h;
    });
    document.getElementById('grand').textContent = fmt(total);
}
function addRow() {
    const tr = document.getElementById('rowTpl').content.firstElementChild.cloneNode(true);
    rows.appendChild(tr);
    recalc();
}
rows.addEventListener('change', e => {
    const tr = e.target.closest('tr');
    if (e.target.classList.contains('sel-barang')) {
        const o = e.target.selectedOptions[0];
        if (IS_JUAL) {
            tr.querySelector('.inp-harga').value = o.dataset.harga || 0;
            const s = tr.querySelector('.stok-view');
            s.textContent = o.value ? o.dataset.stok : '-';
            s.className = 'badge-stok stok-view ' + (+o.dataset.stok <= 10 ? 'bad' : (+o.dataset.stok <= 20 ? 'warn' : 'ok'));
            tr.querySelector('.inp-qty').max = o.dataset.stok;
        }
    }
    recalc();
});
rows.addEventListener('input', recalc);
rows.addEventListener('click', e => {
    if (e.target.closest('.del-row') && rows.children.length > 1) { e.target.closest('tr').remove(); recalc(); }
});
document.getElementById('addRow').addEventListener('click', addRow);
addRow();
</script>
<?= $this->endSection() ?>
