<div class="row"><div class="col-lg-7"><div class="card">
  <div class="card-header pb-0">
    <h6 class="mb-1">Hak akses menu: <?= e($role->nama_role) ?></h6>
    <p class="text-sm mb-0"><?= $terkunci ? 'Hak akses Administrator dikunci agar sistem tidak terkunci dari dalam.' : 'Centang menu yang boleh dibuka role ini. Sidebar dan proteksi URL langsung mengikuti.' ?></p>
  </div>
  <div class="card-body">
    <?= form_open(current_url()) ?>
      <?php foreach ($semua_menu as $m): $wajib = $m->url === 'dashboard'; ?>
      <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" name="menu_id[]" id="m<?= (int) $m->id ?>" value="<?= (int) $m->id ?>"
          <?= in_array((int) $m->id, $diizinkan, TRUE) ? 'checked' : '' ?> <?= ($terkunci || $wajib) ? 'disabled' : '' ?>>
        <label class="form-check-label" for="m<?= (int) $m->id ?>"><?= e($m->nama_menu) ?> <span class="text-xs text-muted">/<?= e($m->url) ?></span><?= $wajib ? ' <span class="text-xs text-muted">(selalu aktif)</span>' : '' ?></label>
      </div>
      <?php endforeach; ?>
      <div class="mt-4">
        <?php if (!$terkunci): ?><button class="btn bg-gradient-primary mb-0">Simpan hak akses</button><?php endif; ?>
        <a href="<?= site_url('roles') ?>" class="btn btn-outline-secondary mb-0">Kembali</a>
      </div>
    <?= form_close() ?>
  </div>
</div></div></div>
