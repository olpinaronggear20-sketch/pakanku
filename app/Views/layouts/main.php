<?php
$seg   = service('request')->getUri()->getSegment(1) ?: 'dashboard';
$user  = session('user') ?? ['nama' => 'Tamu', 'role' => 'kasir'];
$admin = ($user['role'] ?? '') === 'admin';

$menu = [
    ['dashboard', '',          'bi-grid-1x2-fill', 'Dashboard', true],
    ['penjualan', 'penjualan', 'bi-cart-check',    'Penjualan', true],
    ['pembelian', 'pembelian', 'bi-bag-plus',      'Pembelian', $admin],
    ['laporan',   'laporan',   'bi-file-earmark-bar-graph', 'Laporan Penjualan', true],
];
$master = [
    ['barang',    'bi-box-seam',     'Barang',    true],
    ['kategori',  'bi-tags',         'Kategori',  true],
    ['pelanggan', 'bi-people',       'Pelanggan', true],
    ['supplier',  'bi-truck',        'Supplier',  $admin],
    ['karyawan',  'bi-person-badge', 'Karyawan',  $admin],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'PakanKu') ?> · PakanKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <a href="<?= base_url() ?>" class="brand">
            <span class="brand-icon"><i class="bi bi-flower2"></i></span>
            <span>Pakan<b>Ku</b><small>Toko Pakan Ternak</small></span>
        </a>

        <div class="nav-label">Menu Utama</div>
        <nav class="nav flex-column">
            <?php foreach ($menu as [$key, $url, $icon, $label, $show]) : if (! $show) { continue; } ?>
                <a class="nav-link <?= $seg === $key ? 'active' : '' ?>" href="<?= base_url($url) ?>">
                    <i class="bi <?= $icon ?>"></i><?= $label ?>
                </a>
            <?php endforeach ?>
        </nav>

        <div class="nav-label">Data Master</div>
        <nav class="nav flex-column">
            <?php foreach ($master as [$key, $icon, $label, $show]) : if (! $show) { continue; } ?>
                <a class="nav-link <?= $seg === $key ? 'active' : '' ?>" href="<?= base_url($key) ?>">
                    <i class="bi <?= $icon ?>"></i><?= $label ?>
                </a>
            <?php endforeach ?>
        </nav>

        <div class="sidebar-foot">
            <i class="bi bi-database-check"></i> Database 3NF · 9 tabel
        </div>
    </aside>
    <div class="backdrop" id="backdrop"></div>

    <main class="content">
        <header class="topbar">
            <button class="btn btn-icon d-lg-none" id="menuBtn"><i class="bi bi-list"></i></button>
            <div>
                <h1 class="page-title"><?= esc($pageTitle ?? 'PakanKu') ?></h1>
                <div class="page-sub"><?= esc($pageSub ?? '') ?></div>
            </div>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="date-chip d-none d-md-inline-flex"><i class="bi bi-calendar3"></i> <?= tgl(date('Y-m-d')) ?></span>
                <div class="dropdown">
                    <button class="user-btn" data-bs-toggle="dropdown">
                        <span class="avatar"><?= esc(strtoupper(substr($user['nama'], 0, 1))) ?></span>
                        <span class="d-none d-md-block text-start lh-sm">
                            <span class="d-block fw-bold small"><?= esc($user['nama']) ?></span>
                            <span class="role-tag <?= $admin ? 'admin' : '' ?>"><?= esc($user['role']) ?></span>
                        </span>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-2">
                        <li class="px-3 py-2 small text-muted">Masuk sebagai <b><?= esc($user['username'] ?? '') ?></b></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="post" action="<?= base_url('logout') ?>">
                                <?= csrf_field() ?>
                                <button class="dropdown-item rounded-3 text-danger fw-semibold"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <section class="page">
            <?php if (session('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show auto-hide"><i class="bi bi-check-circle-fill me-2"></i><?= esc(session('success')) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif ?>
            <?php if (session('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session('error')) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif ?>

            <?= $this->renderSection('content') ?>
        </section>

        <footer class="foot">© <?= date('Y') ?> PakanKu · Dibangun dengan CodeIgniter 4 &amp; MySQL</footer>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
