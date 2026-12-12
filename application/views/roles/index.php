<div class="card mb-4">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6 class="mb-0">Daftar role</h6>
    <a href="<?= site_url('roles/tambah') ?>" class="btn btn-sm bg-gradient-primary mb-0">Tambah role</a>
  </div>
  <div class="card-body px-0 pt-0 pb-2"><div class="table-responsive p-0">
    <table class="table align-items-center mb-0">
      <thead><tr>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Role</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Deskripsi</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">User</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Menu</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td class="ps-4 text-sm font-weight-bold"><?= e($r->nama_role) ?></td><td class="text-sm"><?= e($r->deskripsi) ?></td>
        <td class="text-sm text-end"><?= (int) $r->jml_user ?></td><td class="text-sm text-end"><?= (int) $r->jml_menu ?></td>
        <td>
          <a href="<?= site_url('roles/akses/' . $r->id) ?>" class="btn btn-sm btn-outline-primary mb-0">Hak akses</a>
          <a href="<?= site_url('roles/ubah/' . $r->id) ?>" class="btn btn-sm btn-outline-secondary mb-0">Ubah</a>
          <?php if ((int) $r->id !== Roles::ROLE_ADMIN): ?>
          <?= form_open('roles/hapus/' . $r->id, ['class' => 'd-inline', 'onsubmit' => "return confirm('Hapus role ini?')"]) ?><button class="btn btn-sm btn-outline-danger mb-0">Hapus</button><?= form_close() ?>
          <?php endif; ?>
        </td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>
</div>
