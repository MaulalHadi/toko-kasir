<div class="row"><div class="col-lg-7"><div class="card">
  <div class="card-header pb-0"><h6><?= e($title) ?></h6></div>
  <div class="card-body">
    <?php if (validation_errors()): ?><div class="alert alert-danger text-white text-sm"><?= validation_errors('<div>', '</div>') ?></div><?php endif; ?>
    <?= form_open(current_url()) ?>
      <label class="form-label" for="nama_role">Nama role</label>
      <input class="form-control mb-3" id="nama_role" name="nama_role" maxlength="50" required value="<?= e(set_value('nama_role', $row ? $row->nama_role : '')) ?>">
      <label class="form-label" for="deskripsi">Deskripsi tanggung jawab</label>
      <textarea class="form-control mb-3" id="deskripsi" name="deskripsi" rows="3" maxlength="255"><?= e(set_value('deskripsi', $row ? $row->deskripsi : '')) ?></textarea>
      <button class="btn bg-gradient-primary mb-0">Simpan</button>
      <a href="<?= site_url('roles') ?>" class="btn btn-outline-secondary mb-0">Batal</a>
    <?= form_close() ?>
  </div>
</div></div></div>
