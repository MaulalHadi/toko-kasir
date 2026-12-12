<div class="row"><div class="col-lg-6"><div class="card">
  <div class="card-header pb-0"><h6><?= e($title) ?></h6></div>
  <div class="card-body">
    <?php if (validation_errors()): ?><div class="alert alert-danger text-white text-sm"><?= validation_errors('<div>', '</div>') ?></div><?php endif; ?>
    <?= form_open(current_url()) ?>
      <label class="form-label" for="nama_kategori">Nama kategori</label>
      <input class="form-control mb-3" id="nama_kategori" name="nama_kategori" maxlength="80" required value="<?= e(set_value('nama_kategori', $row ? $row->nama_kategori : '')) ?>">
      <button class="btn bg-gradient-primary mb-0">Simpan</button>
      <a href="<?= site_url('kategori') ?>" class="btn btn-outline-secondary mb-0">Batal</a>
    <?= form_close() ?>
  </div>
</div></div></div>
