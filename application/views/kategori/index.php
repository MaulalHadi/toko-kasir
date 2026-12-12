<div class="card mb-4">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6 class="mb-0">Daftar kategori</h6>
    <a href="<?= site_url('kategori/tambah') ?>" class="btn btn-sm bg-gradient-primary mb-0">Tambah kategori</a>
  </div>
  <div class="card-body px-0 pt-0 pb-2"><div class="table-responsive p-0">
    <table class="table align-items-center mb-0">
      <thead><tr><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Nama kategori</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah produk</th><th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td class="ps-4 text-sm"><?= e($r->nama_kategori) ?></td><td class="text-sm"><?= (int) $r->jml_produk ?></td>
        <td>
          <a href="<?= site_url('kategori/ubah/' . $r->id) ?>" class="btn btn-sm btn-outline-secondary mb-0">Ubah</a>
          <?= form_open('kategori/hapus/' . $r->id, ['class' => 'd-inline', 'onsubmit' => "return confirm('Hapus kategori ini?')"]) ?><button class="btn btn-sm btn-outline-danger mb-0">Hapus</button><?= form_close() ?>
        </td></tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="3" class="text-center text-sm py-4">Belum ada kategori. Tambahkan kategori pertama.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div></div>
</div>
