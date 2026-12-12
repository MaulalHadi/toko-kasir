<?php $t = toko(); ?>
<div class="row">
  <div class="col-lg-7 mb-4"><div class="card">
    <div class="card-header pb-0"><h6 class="mb-1">Identitas usaha</h6><p class="text-sm mb-0">Tampil di sidebar, halaman login, struk, dan laporan cetak.</p></div>
    <div class="card-body">
      <?php if (validation_errors()): ?><div class="alert alert-danger text-white text-sm"><?= validation_errors('<div>', '</div>') ?></div><?php endif; ?>
      <?= form_open(current_url()) ?>
        <label class="form-label" for="nama_usaha">Nama usaha</label>
        <input class="form-control mb-3" id="nama_usaha" name="nama_usaha" maxlength="60" required value="<?= e(set_value('nama_usaha', $t->nama_usaha)) ?>">
        <label class="form-label" for="tagline">Slogan (opsional)</label>
        <input class="form-control mb-3" id="tagline" name="tagline" maxlength="100" value="<?= e(set_value('tagline', $t->tagline)) ?>">
        <label class="form-label" for="alamat">Alamat</label>
        <textarea class="form-control mb-3" id="alamat" name="alamat" rows="2" maxlength="255"><?= e(set_value('alamat', $t->alamat)) ?></textarea>
        <label class="form-label" for="telepon">Telepon / WhatsApp</label>
        <input class="form-control mb-4" id="telepon" name="telepon" maxlength="20" value="<?= e(set_value('telepon', $t->telepon)) ?>">
        <button class="btn bg-gradient-primary mb-0">Simpan</button>
      <?= form_close() ?>
    </div>
  </div></div>
  <div class="col-lg-5 mb-4"><div class="card receipt-preview">
    <div class="card-header pb-0"><h6 class="mb-0">Pratinjau kepala struk</h6></div>
    <div class="card-body text-center">
      <div class="brand-badge mx-auto mb-2"><?= e(inisial_toko()) ?></div>
      <div class="font-weight-bolder"><?= e($t->nama_usaha) ?></div>
      <?php if ($t->tagline): ?><div class="text-xs text-muted"><?= e($t->tagline) ?></div><?php endif; ?>
      <div class="text-xs mt-2"><?= e($t->alamat ?: 'Alamat belum diisi') ?></div>
      <div class="text-xs"><?= e($t->telepon ?: '') ?></div>
    </div>
  </div></div>
</div>
