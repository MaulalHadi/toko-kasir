<div class="card mb-4">
  <div class="card-header pb-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="mb-0">Daftar produk</h6>
      <a href="<?= site_url('produk/tambah') ?>" class="btn btn-sm bg-gradient-primary mb-0">Tambah produk</a>
    </div>
    <form method="get" action="<?= site_url('produk') ?>" class="row g-2 mb-2">
      <div class="col-md-5"><label class="visually-hidden" for="q">Cari produk</label><input class="form-control" id="q" name="q" placeholder="Cari nama atau kode produk" value="<?= e($q) ?>"></div>
      <div class="col-md-4"><label class="visually-hidden" for="kategori">Kategori</label>
        <select class="form-control" id="kategori" name="kategori"><option value="0">Semua kategori</option>
          <?php foreach ($kategori as $k): ?><option value="<?= (int) $k->id ?>" <?= $kat == $k->id ? 'selected' : '' ?>><?= e($k->nama_kategori) ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-3"><button class="btn btn-outline-secondary mb-0 w-100">Cari</button></div>
    </form>
  </div>
  <div class="card-body px-0 pt-0 pb-2"><div class="table-responsive p-0">
    <table class="table align-items-center mb-0">
      <thead><tr>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Kode</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama produk</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Harga jual</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Stok</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): list($lbl, $warna) = M_produk::status($r); ?>
        <tr><td class="ps-4 text-sm"><?= e($r->kode) ?></td><td class="text-sm"><?= e($r->nama_produk) ?></td><td class="text-sm"><?= e($r->nama_kategori) ?></td>
        <td class="text-sm text-end"><?= rupiah($r->harga_jual) ?></td><td class="text-sm text-end"><?= (int) $r->stok ?></td>
        <td><span class="badge badge-sm bg-gradient-<?= $warna ?>"><?= e($lbl) ?></span></td>
        <td>
          <a href="<?= site_url('produk/ubah/' . $r->id) ?>" class="btn btn-sm btn-outline-secondary mb-0">Ubah</a>
          <?= form_open('produk/hapus/' . $r->id, ['class' => 'd-inline', 'onsubmit' => "return confirm('Hapus produk ini?')"]) ?><button class="btn btn-sm btn-outline-danger mb-0">Hapus</button><?= form_close() ?>
        </td></tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="7" class="text-center text-sm py-4">Produk tidak ditemukan.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div></div>
</div>
