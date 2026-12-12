<div class="card mb-4">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6 class="mb-0">Riwayat stok masuk</h6>
    <a href="<?= site_url('stok_masuk/tambah') ?>" class="btn btn-sm bg-gradient-primary mb-0">Catat stok masuk</a>
  </div>
  <div class="card-body px-0 pt-0 pb-2"><div class="table-responsive p-0">
    <table class="table align-items-center mb-0">
      <thead><tr>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Tanggal</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Produk</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Supplier</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Jumlah</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Harga beli</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Dicatat oleh</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td class="ps-4 text-sm"><?= tgl($r->tanggal, 'd/m/Y') ?></td><td class="text-sm"><?= e($r->nama_produk) ?> <span class="text-xs text-muted"><?= e($r->kode) ?></span></td>
        <td class="text-sm"><?= e($r->nama_supplier) ?></td><td class="text-sm text-end"><?= (int) $r->jumlah ?></td><td class="text-sm text-end"><?= rupiah($r->harga_beli) ?></td><td class="text-sm"><?= e($r->petugas) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-sm py-4">Belum ada stok masuk.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div></div>
</div>
