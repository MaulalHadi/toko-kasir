<div class="print-only"><strong><?= e(toko()->nama_usaha) ?></strong><br><span class="text-sm">Laporan Penjualan, dicetak <?= e(tanggal_id()) ?></span></div>
<div class="card mb-4 no-print"><div class="card-body">
  <form method="get" action="<?= site_url('laporan') ?>" class="row g-2">
    <div class="col-md-4"><label class="form-label" for="dari">Dari tanggal</label><input type="date" class="form-control" id="dari" name="dari" value="<?= e($dari) ?>"></div>
    <div class="col-md-4"><label class="form-label" for="sampai">Sampai tanggal</label><input type="date" class="form-control" id="sampai" name="sampai" value="<?= e($sampai) ?>"></div>
    <div class="col-md-2 d-flex align-items-end"><button class="btn bg-gradient-primary mb-0 w-100">Tampilkan</button></div>
    <div class="col-md-2 d-flex align-items-end"><button type="button" class="btn btn-outline-secondary mb-0 w-100" onclick="window.print()">Cetak</button></div>
  </form>
</div></div>
<div class="row">
  <div class="col-md-6 mb-4"><div class="card"><div class="card-body p-3"><p class="text-sm mb-0 text-uppercase font-weight-bold">Total penjualan</p><h4 class="font-weight-bolder mb-0"><?= rupiah($omzet) ?></h4><span class="text-xs text-muted"><?= tgl($dari, 'd/m/Y') ?> sampai <?= tgl($sampai, 'd/m/Y') ?></span></div></div></div>
  <div class="col-md-6 mb-4"><div class="card"><div class="card-body p-3"><p class="text-sm mb-0 text-uppercase font-weight-bold">Jumlah transaksi</p><h4 class="font-weight-bolder mb-0"><?= count($rows) ?></h4></div></div></div>
</div>
<div class="row">
  <div class="col-lg-7 mb-4"><div class="card h-100"><div class="card-header pb-0"><h6>Daftar transaksi</h6></div>
    <div class="card-body px-0 pt-0 pb-2"><div class="table-responsive"><table class="table align-items-center mb-0">
      <thead><tr><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">No. transaksi</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Waktu</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kasir</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Total</th></tr></thead>
      <tbody><?php foreach ($rows as $r): ?><tr><td class="ps-4 text-sm"><?= e($r->no_transaksi) ?></td><td class="text-sm"><?= tgl($r->tanggal) ?></td><td class="text-sm"><?= e($r->kasir) ?></td><td class="text-sm text-end"><?= rupiah($r->total) ?></td></tr><?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="4" class="text-center text-sm py-4">Tidak ada transaksi pada periode ini.</td></tr><?php endif; ?></tbody>
    </table></div></div></div></div>
  <div class="col-lg-5 mb-4"><div class="card h-100"><div class="card-header pb-0"><h6>Produk terjual</h6></div>
    <div class="card-body px-0 pt-0 pb-2"><div class="table-responsive"><table class="table align-items-center mb-0">
      <thead><tr><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Produk</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Terjual</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Omzet</th></tr></thead>
      <tbody><?php foreach ($rekap as $r): ?><tr><td class="ps-4 text-sm"><?= e($r->nama_produk) ?></td><td class="text-sm text-end"><?= (int) $r->terjual ?></td><td class="text-sm text-end"><?= rupiah($r->omzet) ?></td></tr><?php endforeach; ?>
      <?php if (!$rekap): ?><tr><td colspan="3" class="text-center text-sm py-4">Belum ada penjualan.</td></tr><?php endif; ?></tbody>
    </table></div></div></div></div>
</div>
