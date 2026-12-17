<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card-box">
    <div class="toolbar">
        <form method="get" class="filter-bar" action="<?= base_url($route) ?>">
            <div class="search"><i class="bi bi-search"></i>
                <input type="search" name="q" value="<?= esc($filter['q'] ?? '') ?>" class="form-control" placeholder="Cari <?= strtolower($title) ?>...">
            </div>
            <?php foreach ($fields as $f) : if ($f['type'] !== 'select') { continue; } ?>
                <select name="<?= $f['name'] ?>" class="form-select" data-autosubmit>
                    <option value="">Semua <?= esc($f['label']) ?></option>
                    <?php foreach ($options[$f['name']] ?? [] as $id => $label) : ?>
                        <option value="<?= esc($id) ?>" <?= ($filter[$f['name']] ?? '') === (string) $id ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach ?>
                </select>
            <?php endforeach ?>
            <?php foreach ($extra as $name => $def) : ?>
                <select name="<?= $name ?>" class="form-select" data-autosubmit>
                    <option value=""><?= esc($def['label']) ?></option>
                    <?php foreach ($def['options'] as $val => $label) : ?>
                        <option value="<?= esc($val) ?>" <?= ($filter[$name] ?? '') === (string) $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach ?>
                </select>
            <?php endforeach ?>
            <button class="btn btn-soft-brand"><i class="bi bi-funnel me-1"></i> Filter</button>
            <?php if (array_filter($filter)) : ?>
                <a href="<?= base_url($route) ?>" class="btn btn-light"><i class="bi bi-x-lg me-1"></i> Reset</a>
            <?php endif ?>
        </form>
        <a href="<?= base_url($route . '/create') ?>" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> Tambah <?= esc($title) ?></a>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0" id="tbl">
            <thead>
                <tr>
                    <th>Kode</th>
                    <?php foreach ($fields as $f) : ?>
                        <th class="<?= in_array($f['type'], ['money', 'stok'], true) ? 'text-end' : '' ?>"><?= esc($f['label']) ?></th>
                    <?php endforeach ?>
                    <th class="text-end" style="width:110px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r) : ?>
                <tr>
                    <td><span class="code"><?= esc($r[$pk]) ?></span></td>
                    <?php foreach ($fields as $f) :
                        $v = $r[$f['show'] ?? $f['name']] ?? ''; ?>
                        <?php if ($f['type'] === 'money') : ?>
                            <td class="text-end fw-semibold"><?= rupiah($v) ?></td>
                        <?php elseif ($f['type'] === 'stok') : ?>
                            <td class="text-end"><span class="badge-stok <?= $v <= 10 ? 'bad' : ($v <= 20 ? 'warn' : 'ok') ?>"><?= (int) $v ?></span></td>
                        <?php elseif ($f['type'] === 'select') : ?>
                            <td><span class="pill"><?= esc($v) ?></span></td>
                        <?php else : ?>
                            <td><?= esc($v) ?: '<span class="text-muted">-</span>' ?></td>
                        <?php endif ?>
                    <?php endforeach ?>
                    <td class="text-end">
                        <a href="<?= base_url($route . '/edit/' . $r[$pk]) ?>" class="btn btn-icon btn-soft-blue" title="Edit"><i class="bi bi-pencil-square"></i></a>
                        <form method="post" action="<?= base_url($route . '/delete/' . $r[$pk]) ?>" class="d-inline form-delete" data-name="<?= esc($r[$pk]) ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-icon btn-soft-red" title="Hapus"><i class="bi bi-trash3"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (! $rows) : ?>
                <tr><td colspan="<?= count($fields) + 2 ?>" class="empty"><i class="bi bi-inbox"></i><br><?= array_filter($filter) ? 'Tidak ada data yang cocok dengan filter.' : 'Belum ada data ' . strtolower($title) . '.' ?></td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
    <div class="table-foot"><?= count($rows) ?> data<?= array_filter($filter) ? ' ditemukan' : '' ?></div>
</div>
<?= $this->endSection() ?>
