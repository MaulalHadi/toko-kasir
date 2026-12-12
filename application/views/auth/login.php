<?php $t = toko(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
  <title>Masuk | <?= e($t->nama_usaha) ?></title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="<?= base_url('assets/css/argon-dashboard.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/toko.css') ?>" rel="stylesheet">
</head>
<body class="bg-gray-100">
<div class="login-wrap">
  <section class="login-hero">
    <div class="d-flex align-items-center gap-3">
      <span class="brand-badge"><?= e(inisial_toko()) ?></span>
      <strong class="fs-5"><?= e($t->nama_usaha) ?></strong>
    </div>
    <div>
      <h1>Kasir dan stok toko, rapi dalam satu layar.</h1>
      <p><?= e($t->tagline ?: 'Catat penjualan, pantau stok, dan lihat laporan tanpa buku tulis.') ?></p>
      <ul>
        <li><?= ikon("ni-shop", 16) ?><span>Transaksi kasir cepat dengan kembalian otomatis.</span></li>
        <li><?= ikon("ni-box-2", 16) ?><span>Stok berkurang sendiri dan ada peringatan restock.</span></li>
        <li><?= ikon("ni-chart-bar-32", 16) ?><span>Laporan penjualan dan stok untuk pemilik.</span></li>
      </ul>
    </div>
    <div class="text-sm" style="opacity:.8"><?= e(trim($t->alamat . ($t->telepon ? ', ' . $t->telepon : ''))) ?></div>
  </section>
  <section class="login-side">
    <div class="login-card">
      <h3 class="font-weight-bolder mb-1">Masuk</h3>
      <p class="text-sm mb-4">Gunakan akun yang diberikan Administrator.</p>
      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger text-white text-sm" role="alert"><?= e($this->session->flashdata('error')) ?></div>
      <?php endif; ?>
      <?= form_open('auth/login', ['autocomplete' => 'off']) ?>
        <label class="form-label" for="email">Email</label>
        <input type="email" class="form-control mb-3" id="email" name="email" placeholder="nama@toko.test" required autofocus>
        <label class="form-label" for="password">Kata sandi</label>
        <input type="password" class="form-control mb-4" id="password" name="password" required>
        <button type="submit" class="btn bg-gradient-primary w-100 mb-0">Masuk</button>
      <?= form_close() ?>
    </div>
  </section>
</div>
</body>
</html>
