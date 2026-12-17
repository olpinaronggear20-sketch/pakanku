<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · PakanKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="login-body">
<div class="login-wrap">
    <div class="login-hero">
        <div class="hero-blob b1"></div><div class="hero-blob b2"></div>
        <div class="brand mb-4">
            <span class="brand-icon"><i class="bi bi-flower2"></i></span>
            <span>Pakan<b>Ku</b></span>
        </div>
        <h2>Kelola toko pakan ternak<br>lebih cepat &amp; rapi.</h2>
        <p>Stok, penjualan, pembelian, dan laporan dalam satu aplikasi.</p>
        <ul class="hero-list">
            <li><i class="bi bi-check-circle-fill"></i> Stok otomatis terupdate</li>
            <li><i class="bi bi-check-circle-fill"></i> Laporan penjualan per periode</li>
            <li><i class="bi bi-check-circle-fill"></i> Cetak nota &amp; export data</li>
        </ul>
    </div>

    <div class="login-form">
        <div class="login-card">
            <h3>Selamat datang 👋</h3>
            <p class="text-muted mb-4">Masuk untuk melanjutkan ke dashboard.</p>

            <?php if (session('error')) : ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session('error')) ?></div>
            <?php endif ?>
            <?php if (session('success')) : ?>
                <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?= esc(session('success')) ?></div>
            <?php endif ?>

            <form method="post" action="<?= base_url('login') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-icon"><i class="bi bi-person"></i>
                        <input type="text" name="username" class="form-control" value="<?= esc(old('username')) ?>" placeholder="Masukkan username" autofocus required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-icon"><i class="bi bi-lock"></i>
                        <input type="password" name="password" id="pw" class="form-control" placeholder="Masukkan password" required>
                        <button type="button" class="eye" id="togglePw" tabindex="-1"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <button class="btn btn-brand w-100 py-2">Masuk <i class="bi bi-arrow-right ms-1"></i></button>
            </form>

            <div class="demo-box">
                <small class="fw-bold d-block mb-1">Akun demo</small>
                <div><code>admin</code> / <code>admin123</code> <span class="text-muted">· akses penuh</span></div>
                <div><code>kasir</code> / <code>kasir123</code> <span class="text-muted">· akses terbatas</span></div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('togglePw').addEventListener('click', e => {
    const i = document.getElementById('pw'), show = i.type === 'password';
    i.type = show ? 'text' : 'password';
    e.currentTarget.innerHTML = '<i class="bi bi-eye' + (show ? '-slash' : '') + '"></i>';
});
</script>
</body>
</html>
