<div class="row"><div class="col-lg-7"><div class="card">
  <div class="card-header pb-0"><h6><?= e($title) ?></h6></div>
  <div class="card-body">
    <?php if (validation_errors()): ?><div class="alert alert-danger text-white text-sm"><?= validation_errors('<div>', '</div>') ?></div><?php endif; ?>
    <?= form_open(current_url()) ?>
      <label class="form-label" for="nama_supplier">Nama supplier</label>
      <input class="form-control mb-3" id="nama_supplier" name="nama_supplier" maxlength="100" required value="<?= e(set_value('nama_supplier', $row ? $row->nama_supplier : '')) ?>">
      <label class="form-label" for="telepon">Telepon</label>
      <input class="form-control mb-3" id="telepon" name="telepon" maxlength="20" value="<?= e(set_value('telepon', $row ? $row->telepon : '')) ?>">
      <label class="form-label" for="alamat">Alamat</label>
      <textarea class="form-control mb-3" id="alamat" name="alamat" rows="2" maxlength="255"><?= e(set_value('alamat', $row ? $row->alamat : '')) ?></textarea>
      <button class="btn bg-gradient-primary mb-0">Simpan</button>
      <a href="<?= site_url('supplier') ?>" class="btn btn-outline-secondary mb-0">Batal</a>
    <?= form_close() ?>
  </div>
</div></div></div>
