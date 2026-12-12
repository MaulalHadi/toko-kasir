<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
  <title><?= e($title) ?> | <?= e(toko()->nama_usaha) ?></title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link id="pagestyle" href="<?= base_url('assets/css/argon-dashboard.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/toko.css') ?>" rel="stylesheet">
  <style>@media print{.sidenav,.navbar-main,.no-print{display:none!important}.main-content{margin-left:0!important}}</style>
</head>
<body class="g-sidenav-show bg-gray-100">
  <div class="band"></div>

  <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" href="<?= site_url('dashboard') ?>">
        <span class="brand-badge"><?= e(inisial_toko()) ?></span>
        <span class="brand-text"><strong><?= e(toko()->nama_usaha) ?></strong><small><?= e($this->session->userdata('role_name')) ?></small></span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <?php foreach ($menus as $m): ?>
        <li class="nav-item">
          <a class="nav-link <?= $current === $m->url ? 'active' : '' ?>" href="<?= site_url($m->url) ?>">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <?= ikon($m->icon, 16) ?>
            </div>
            <span class="nav-link-text ms-1"><?= e($m->nama_menu) ?></span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </aside>

  <main class="main-content position-relative border-radius-lg">
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="false">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><span class="opacity-5 text-white">Halaman</span></li>
            <li class="breadcrumb-item text-sm text-white active" aria-current="page"><?= e($title) ?></li>
          </ol>
          <h6 class="font-weight-bolder text-white mb-0"><?= e($title) ?></h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <ul class="navbar-nav ms-md-auto justify-content-end">
            <li class="nav-item d-flex align-items-center">
              <span class="nav-link text-white font-weight-bold px-0">
                <?= ikon("ni-single-02", 16, "me-sm-1") ?>
                <span class="d-sm-inline d-none"><?= e($this->session->userdata('nama')) ?> (<?= e($this->session->userdata('role_name')) ?>)</span>
              </span>
            </li>
            <li class="nav-item d-flex align-items-center ps-4">
              <a href="<?= site_url('auth/logout') ?>" class="nav-link text-white font-weight-bold px-0">
                <?= ikon("ni-button-power", 16, "me-sm-1") ?><span class="d-sm-inline d-none">Keluar</span>
              </a>
            </li>
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav" aria-label="Buka menu">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line bg-white"></i><i class="sidenav-toggler-line bg-white"></i><i class="sidenav-toggler-line bg-white"></i>
                </div>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container-fluid py-4">
      <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success text-white no-print" role="alert"><?= e($this->session->flashdata('success')) ?></div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger text-white no-print" role="alert"><?= e($this->session->flashdata('error')) ?></div>
      <?php endif; ?>
