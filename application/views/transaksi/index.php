<div class="card mb-4">
  <div class="card-header pb-0">
    <h6 class="mb-3">Riwayat transaksi <?= $semua_data ? '' : '<span class="text-xs text-muted">(hanya milik Anda)</span>' ?></h6>
    <form method="get" action="<?= site_url('transaksi') ?>" class="row g-2 mb-2">
      <div class="col-md-4"><label class="form-label" for="dari">Dari tanggal</label><input type="date" class="form-control" id="dari" name="dari" value="<?= e($dari) ?>"></div>
      <div class="col-md-4"><label class="form-label" for="sampai">Sampai tanggal</label><input type="date" class="form-control" id="sampai" name="sampai" value="<?= e($sampai) ?>"></div>
      <div class="col-md-4 d-flex align-items-end"><button class="btn btn-outline-secondary mb-0 w-100">Tampilkan</button></div>
    </form>
  </div>
  <div class="card-body px-0 pt-0 pb-2"><div class="table-responsive p-0">
    <table class="table align-items-center mb-0">
      <thead><tr>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">No. transaksi</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Waktu</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kasir</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Item</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Total</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td class="ps-4 text-sm"><?= e($r->no_transaksi) ?></td><td class="text-sm"><?= tgl($r->tanggal) ?></td><td class="text-sm"><?= e($r->kasir) ?></td>
        <td class="text-sm text-end"><?= (int) $r->jml_item ?></td><td class="text-sm text-end"><?= rupiah($r->total) ?></td>
        <td><a href="<?= site_url('transaksi/detail/' . $r->id) ?>" class="btn btn-sm btn-outline-secondary mb-0">Lihat</a></td></tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-sm py-4">Tidak ada transaksi pada rentang tanggal ini.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div></div>
</div>
