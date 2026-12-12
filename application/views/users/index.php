<div class="card mb-4">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6 class="mb-0">Daftar akun pengguna</h6>
    <a href="<?= site_url('users/tambah') ?>" class="btn btn-sm bg-gradient-primary mb-0">Tambah user</a>
  </div>
  <div class="card-body px-0 pt-0 pb-2"><div class="table-responsive p-0">
    <table class="table align-items-center mb-0">
      <thead><tr>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Nama</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Role</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td class="ps-4 text-sm"><?= e($r->nama) ?></td><td class="text-sm"><?= e($r->email) ?></td><td class="text-sm"><?= e($r->nama_role) ?></td>
        <td><span class="badge badge-sm bg-gradient-<?= $r->is_active ? 'success' : 'secondary' ?>"><?= $r->is_active ? 'Aktif' : 'Nonaktif' ?></span></td>
        <td>
          <a href="<?= site_url('users/ubah/' . $r->id) ?>" class="btn btn-sm btn-outline-secondary mb-0">Ubah</a>
          <?php if ((int) $r->id !== (int) $this->session->userdata('user_id')): ?>
          <?= form_open('users/hapus/' . $r->id, ['class' => 'd-inline', 'onsubmit' => "return confirm('Hapus user ini?')"]) ?><button class="btn btn-sm btn-outline-danger mb-0">Hapus</button><?= form_close() ?>
          <?php endif; ?>
        </td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>
</div>
