<div class="row">
  <div class="col-lg-6 mb-4"><div class="card"><div class="card-header pb-0"><h6>Data akun</h6></div><div class="card-body">
    <?= form_open('profile/simpan') ?>
      <label class="form-label" for="nama">Nama lengkap</label>
      <input class="form-control mb-3" id="nama" name="nama" maxlength="100" required value="<?= e($user->nama) ?>">
      <label class="form-label" for="email">Email</label>
      <input class="form-control mb-3" id="email" value="<?= e($user->email) ?>" disabled>
      <label class="form-label" for="role">Role</label>
      <input class="form-control mb-3" id="role" value="<?= e($this->session->userdata('role_name')) ?>" disabled>
      <button class="btn bg-gradient-primary mb-0">Simpan profil</button>
    <?= form_close() ?>
  </div></div></div>
  <div class="col-lg-6 mb-4"><div class="card"><div class="card-header pb-0"><h6>Ganti kata sandi</h6></div><div class="card-body">
    <?= form_open('profile/password', ['autocomplete' => 'off']) ?>
      <label class="form-label" for="lama">Kata sandi lama</label>
      <input type="password" class="form-control mb-3" id="lama" name="lama" required autocomplete="current-password">
      <label class="form-label" for="baru">Kata sandi baru (minimal 8 karakter)</label>
      <input type="password" class="form-control mb-3" id="baru" name="baru" minlength="8" maxlength="72" required autocomplete="new-password">
      <label class="form-label" for="konfirmasi">Ulangi kata sandi baru</label>
      <input type="password" class="form-control mb-3" id="konfirmasi" name="konfirmasi" required autocomplete="new-password">
      <button class="btn bg-gradient-primary mb-0">Ganti kata sandi</button>
    <?= form_close() ?>
  </div></div></div>
</div>
