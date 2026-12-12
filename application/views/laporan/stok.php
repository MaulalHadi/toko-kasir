<div class="print-only"><strong><?= e(toko()->nama_usaha) ?></strong><br><span class="text-sm">Laporan Stok, dicetak <?= e(tanggal_id()) ?></span></div>
<div class="card mb-4 no-print"><div class="card-body d-flex flex-wrap gap-2 align-items-center">
  <a href="<?= site_url('laporan_stok') ?>" class="btn <?= $hanya ? 'btn-outline-secondary' : 'bg-gradient-primary' ?> mb-0">Semua produk</a>
  <a href="<?= site_url('laporan_stok?menipis=1') ?>" class="btn <?= $hanya ? 'bg-gradient-primary' : 'btn-outline-secondary' ?> mb-0">Perlu restock</a>
  <button type="button" class="btn btn-outline-secondary mb-0 ms-auto" onclick="window.print()">Cetak</button>
</div></div>
<div class="card mb-4">
  <div class="card-header pb-0"><h6 class="mb-0">Laporan stok</h6><span class="text-xs text-muted">Nilai persediaan (stok x harga beli): <?= rupiah($nilai) ?></span></div>
  <div class="card-body px-0 pt-0 pb-2"><div class="table-responsive"><table class="table align-items-center mb-0">
    <thead><tr><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Kode</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Produk</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Stok</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Minimum</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th></tr></thead>
    <tbody><?php foreach ($rows as $r): list($lbl, $warna) = M_produk::status($r); ?>
      <tr><td class="ps-4 text-sm"><?= e($r->kode) ?></td><td class="text-sm"><?= e($r->nama_produk) ?></td><td class="text-sm"><?= e($r->nama_kategori) ?></td><td class="text-sm text-end"><?= (int) $r->stok ?></td><td class="text-sm text-end"><?= (int) $r->stok_minimum ?></td><td><span class="badge badge-sm bg-gradient-<?= $warna ?>"><?= e($lbl) ?></span></td></tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-sm py-4">Tidak ada produk yang perlu restock.</td></tr><?php endif; ?></tbody>
  </table></div></div>
</div>
