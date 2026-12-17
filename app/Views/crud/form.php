<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session('errors') ?? []; $isEdit = $row !== null; ?>
<div class="row justify-content-center">
    <div class="col-xl-7 col-lg-9">
        <div class="card-box">
            <div class="card-head">
                <h5><i class="bi <?= $icon ?> me-2 text-brand"></i><?= $isEdit ? 'Edit' : 'Tambah' ?> <?= esc($title) ?></h5>
                <span class="code"><?= esc($kode) ?></span>
            </div>

            <form method="post" action="<?= base_url($route . ($isEdit ? '/update/' . $kode : '/store')) ?>" novalidate>
                <?= csrf_field() ?>
                <div class="row g-3">
                <?php foreach ($fields as $f) :
                    $n   = $f['name'];
                    $val = old($n, $row[$n] ?? ''); ?>
                    <div class="<?= $f['type'] === 'textarea' ? 'col-12' : (in_array($f['type'], ['money', 'stok', 'select'], true) ? 'col-md-6' : 'col-12') ?>">
                        <label class="form-label" for="<?= $n ?>"><?= esc($f['label']) ?><?= ($f['required'] ?? true) ? ' <span class="text-danger">*</span>' : '' ?></label>

                        <?php if ($f['type'] === 'select') : ?>
                            <select name="<?= $n ?>" id="<?= $n ?>" class="form-select <?= isset($errors[$n]) ? 'is-invalid' : '' ?>">
                                <option value="">- Pilih <?= esc($f['label']) ?> -</option>
                                <?php foreach ($options[$n] ?? [] as $id => $label) : ?>
                                    <option value="<?= esc($id) ?>" <?= (string) $val === (string) $id ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach ?>
                            </select>
                        <?php elseif ($f['type'] === 'textarea') : ?>
                            <textarea name="<?= $n ?>" id="<?= $n ?>" rows="3" class="form-control <?= isset($errors[$n]) ? 'is-invalid' : '' ?>"><?= esc($val) ?></textarea>
                        <?php elseif ($f['type'] === 'money') : ?>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" min="0" name="<?= $n ?>" id="<?= $n ?>" value="<?= esc($val) ?>" class="form-control <?= isset($errors[$n]) ? 'is-invalid' : '' ?>">
                            </div>
                        <?php elseif ($f['type'] === 'stok') : ?>
                            <input type="number" min="0" name="<?= $n ?>" id="<?= $n ?>" value="<?= esc($val) ?>" class="form-control <?= isset($errors[$n]) ? 'is-invalid' : '' ?>">
                        <?php else : ?>
                            <input type="text" name="<?= $n ?>" id="<?= $n ?>" value="<?= esc($val) ?>" placeholder="<?= esc($f['placeholder'] ?? '') ?>" class="form-control <?= isset($errors[$n]) ? 'is-invalid' : '' ?>">
                        <?php endif ?>

                        <?php if (isset($errors[$n])) : ?><div class="invalid-feedback d-block"><?= esc($errors[$n]) ?></div><?php endif ?>
                    </div>
                <?php endforeach ?>
                </div>

                <div class="form-actions">
                    <a href="<?= base_url($route) ?>" class="btn btn-light">Batal</a>
                    <button class="btn btn-brand"><i class="bi bi-check2-circle me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
