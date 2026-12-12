<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card text-center">
      <div class="card-body py-5">
        <h1 class="display-1 text-danger mb-0">403</h1>
        <h4 class="mb-2">Akses ditolak</h4>
        <p class="text-sm mb-4">Role Anda (<?= e($this->session->userdata('role_name')) ?>) tidak memiliki izin untuk membuka halaman ini.</p>
        <a href="<?= site_url('dashboard') ?>" class="btn bg-gradient-primary mb-0">Kembali ke Dashboard</a>
      </div>
    </div>
  </div>
</div>
