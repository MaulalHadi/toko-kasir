<?php $diri = !empty($diri_sendiri); ?>
<div class="row"><div class="col-lg-7"><div class="card">
  <div class="card-header pb-0"><h6><?= e($title) ?></h6></div>
  <div class="card-body">
    <?php if (validation_errors()): ?><div class="alert alert-danger text-white text-sm"><?= validation_errors('<div>', '</div>') ?></div><?php endif; ?>
    <?= form_open(current_url(), ['autocomplete' => 'off']) ?>
      <label class="form-label" for="nama">Nama lengkap</label>
      <input class="form-control mb-3" id="nama" name="nama" maxlength="100" required value="<?= e(set_value('nama', $row ? $row->nama : '')) ?>">
      <label class="form-label" for="email">Email</label>
      <input type="email" class="form-control mb-3" id="email" name="email" maxlength="100" required value="<?= e(set_value('email', $row ? $row->email : '')) ?>">
      <label class="form-label" for="role_id">Role</label>
      <select class="form-control mb-3" id="role_id" name="role_id" required <?= $diri ? 'disabled' : '' ?>>
        <?php $sel = set_value('role_id', $row ? $row->role_id : ''); foreach ($roles as $r): ?>
          <option value="<?= (int) $r->id ?>" <?= (string) $sel === (string) $r->id ? 'selected' : '' ?>><?= e($r->nama_role) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if ($diri): ?><input type="hidden" name="role_id" value="<?= (int) $row->role_id ?>"><p class="text-xs text-muted">Anda tidak dapat mengubah role atau status akun sendiri.</p><?php endif; ?>
      <label class="form-label" for="password">Kata sandi <?= $row ? '(kosongkan jika tidak diganti)' : '' ?></label>
      <input type="password" class="form-control mb-3" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" <?= $row ? '' : 'required' ?>>
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= set_checkbox('is_active', '1', $row ? (bool) $row->is_active : TRUE) ?> <?= $diri ? 'disabled' : '' ?>>
        <label class="form-check-label" for="is_active">Akun aktif</label>
      </div>
      <button class="btn bg-gradient-primary mb-0">Simpan</button>
      <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary mb-0">Batal</a>
    <?= form_close() ?>
  </div>
</div></div></div>
